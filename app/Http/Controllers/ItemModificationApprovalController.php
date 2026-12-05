<?php

namespace App\Http\Controllers;

use App\Models\BarItem;
use App\Models\FoodItem;
use App\Models\InventoryTransaction;
use App\Models\ItemModificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ItemModificationApprovalController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('approve-item-modifications');

        $query = ItemModificationRequest::with(['requester', 'reviewer'])->latest();

        if ($request->filled('type')) {
            if ($request->type === 'laundry') {
                $query->whereRaw('1 = 0');
            } else {
                $query->where('item_type', $request->type);
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            // Default to pending first
            $query->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'rejected' THEN 3 ELSE 4 END");
        }

        $requests = $query->paginate(20)->withQueryString();

        $restockRequests = collect();
        if (!$request->filled('type') || $request->type === 'laundry') {
            $restockQuery = InventoryTransaction::with(['item', 'creator'])
                ->where('transaction_type', 'restock')
                ->latest();

            if ($request->filled('status')) {
                $mappedStatus = $request->status === 'rejected' ? 'denied' : $request->status;
                $restockQuery->where('status', $mappedStatus);
            } else {
                $restockQuery->whereIn('status', ['pending', 'approved', 'denied'])
                    ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'approved' THEN 2 WHEN 'denied' THEN 3 ELSE 4 END");
            }

            $restockRequests = $restockQuery->take(30)->get();
        }

        $pendingCount = ItemModificationRequest::where('status', 'pending')->count()
            + InventoryTransaction::where('transaction_type', 'restock')->where('status', 'pending')->count();

        return view('approvals.index', compact('requests', 'restockRequests', 'pendingCount'));
    }

    public function approve(ItemModificationRequest $approval)
    {
        Gate::authorize('approve-item-modifications');

        if (!$approval->isPending()) {
            return back()->with('error', 'This modification request has already been processed.');
        }

        $payload = $approval->payload;

        if ($approval->item_type === 'food') {
            if ($approval->action === 'create') {
                FoodItem::create($payload);
            } elseif ($approval->action === 'update') {
                $item = FoodItem::find($approval->item_id);
                if ($item) {
                    $item->update($payload);
                }
            } elseif ($approval->action === 'delete') {
                $item = FoodItem::find($approval->item_id);
                if ($item) {
                    $item->delete();
                }
            }
        } elseif ($approval->item_type === 'bar') {
            if ($approval->action === 'create') {
                BarItem::create($payload);
            } elseif ($approval->action === 'update') {
                $item = BarItem::find($approval->item_id);
                if ($item) {
                    $item->update($payload);
                }
            } elseif ($approval->action === 'delete') {
                $item = BarItem::find($approval->item_id);
                if ($item) {
                    $item->delete();
                }
            }
        }

        $approval->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
        ]);

        return back()->with('success', 'Modification request approved and applied successfully.');
    }

    public function reject(Request $request, ItemModificationRequest $approval)
    {
        Gate::authorize('approve-item-modifications');

        if (!$approval->isPending()) {
            return back()->with('error', 'This modification request has already been processed.');
        }

        $approval->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'rejection_reason' => $request->input('rejection_reason', 'Rejected by administrator.'),
        ]);

        return back()->with('success', 'Modification request rejected.');
    }
}
