<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\LaundryItem;
use App\Models\Department;
use App\Models\Room;
use App\Services\HousekeepingLinenSetup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class InventorySynchronizationController extends Controller
{
    /**
     * Housekeeping picks clean laundered items needed for daily room cleaning,
     * immediately deducting from available clean stock and tracking in housekeeping.
     */
    public function issueDaily(Request $request)
    {
        HousekeepingLinenSetup::ensureReady();

        $request->validate([
            'issue_date' => 'required|date',
            'room_id' => 'nullable|exists:rooms,id',
            'notes' => 'nullable|string|max:500',
            'quantities' => 'required|array',
            'quantities.*' => 'nullable|integer|min:0',
        ]);

        $selected = collect($request->input('quantities', []))
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($selected->isEmpty()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter a quantity of at least 1 for the items needed.');
        }

        $housekeeping = Department::where('name', 'Housekeeping')->first();
        $laundry = Department::where('name', 'Laundry')->first();
        $hasIssueDate = HousekeepingLinenSetup::hasColumn('issue_date');
        $hasRoomId = HousekeepingLinenSetup::hasColumn('room_id');

        $summaryParts = [];

        DB::transaction(function () use ($selected, $request, $housekeeping, $laundry, $hasIssueDate, $hasRoomId, &$summaryParts) {
            $items = LaundryItem::whereIn('id', $selected->keys())
                ->where('is_active', true)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($selected as $itemId => $qty) {
                $item = $items->get($itemId);
                if (!$item) {
                    throw ValidationException::withMessages([
                        "quantities.{$itemId}" => 'Selected linen item is unavailable or inactive.',
                    ]);
                }

                if ($item->stock_quantity < $qty) {
                    throw ValidationException::withMessages([
                        "quantities.{$itemId}" => "Insufficient clean stock for {$item->name}. Available: {$item->stock_quantity} {$item->unit}, Requested: {$qty}.",
                    ]);
                }
            }

            foreach ($selected as $itemId => $qty) {
                $item = $items->get($itemId);
                $item->decrement('stock_quantity', $qty);
                $item->increment('in_housekeeping_quantity', $qty);

                $notes = $request->notes;
                if (!$hasIssueDate) {
                    $notes = trim('Date: ' . $request->issue_date . ($notes ? ' | ' . $notes : ''));
                }
                if (!$hasRoomId && $request->room_id) {
                    $roomNumber = Room::whereKey($request->room_id)->value('room_number');
                    if ($roomNumber) {
                        $notes = trim('Room ' . $roomNumber . ($notes ? ' | ' . $notes : ''));
                    }
                }

                $payload = [
                    'laundry_item_id' => $item->id,
                    'from_department_id' => $laundry?->id,
                    'to_department_id' => $housekeeping?->id,
                    'quantity' => $qty,
                    'transaction_type' => 'daily_issue',
                    'status' => 'completed',
                    'notes' => $notes,
                    'created_by' => Auth::id(),
                ];

                if ($hasIssueDate) {
                    $payload['issue_date'] = $request->issue_date;
                }
                if ($hasRoomId) {
                    $payload['room_id'] = $request->room_id ?: null;
                }

                InventoryTransaction::create($payload);

                $summaryParts[] = "{$qty} {$item->unit} {$item->name}";
            }
        });

        return redirect()->back()->with(
            'success',
            'Linen issued for ' . $request->issue_date . ' (' . implode(', ', $summaryParts) . ') and deducted from available stock.'
        );
    }

    /**
     * Housekeeping sends dirty or unused items back to Laundry (creates pending request).
     */
    public function collectDirty(Request $request)
    {
        HousekeepingLinenSetup::ensureReady();

        $request->validate([
            'laundry_item_id' => 'required|exists:laundry_items,id',
            'quantity' => 'required|integer|min:1',
            'return_condition' => 'nullable|in:dirty,clean',
            'room_id' => 'nullable|exists:rooms,id',
            'notes' => 'nullable|string|max:500',
        ]);

        $item = LaundryItem::findOrFail($request->laundry_item_id);

        if ($item->in_housekeeping_quantity < $request->quantity) {
            return redirect()->back()->with(
                'error',
                "Cannot return {$request->quantity} {$item->unit} of {$item->name}. Only {$item->in_housekeeping_quantity} {$item->unit} currently in housekeeping."
            );
        }

        $housekeeping = Department::where('name', 'Housekeeping')->first();
        $laundry = Department::where('name', 'Laundry')->first();
        $hasRoomId = HousekeepingLinenSetup::hasColumn('room_id');
        $hasReturnCondition = HousekeepingLinenSetup::hasColumn('return_condition');

        $notes = $request->notes;
        if (!$hasReturnCondition && $request->input('return_condition') === 'dirty') {
            $notes = trim('[Dirty] ' . ($notes ?? ''));
        }

        $payload = [
            'laundry_item_id' => $item->id,
            'from_department_id' => $housekeeping?->id,
            'to_department_id' => $laundry?->id,
            'quantity' => $request->quantity,
            'transaction_type' => 'dirty_collection',
            'status' => 'pending',
            'notes' => $notes,
            'created_by' => Auth::id(),
        ];

        if ($hasRoomId) {
            $payload['room_id'] = $request->room_id ?: null;
        }
        if ($hasReturnCondition) {
            $payload['return_condition'] = $request->input('return_condition');
        }

        InventoryTransaction::create($payload);

        return redirect()->back()->with('success', 'Return submitted. Awaiting Laundry approval.');
    }

    /**
     * Housekeeping requests clean items from Laundry (creates pending request).
     */
    public function requestClean(Request $request)
    {
        $request->validate([
            'laundry_item_id' => 'required|exists:laundry_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = LaundryItem::findOrFail($request->laundry_item_id);
        $housekeeping = Department::where('name', 'Housekeeping')->first();
        $laundry = Department::where('name', 'Laundry')->first();

        InventoryTransaction::create([
            'laundry_item_id' => $item->id,
            'from_department_id' => $laundry?->id,
            'to_department_id' => $housekeeping?->id,
            'quantity' => $request->quantity,
            'transaction_type' => 'clean_delivery',
            'status' => 'pending',
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Request submitted. Awaiting Laundry approval.');
    }

    /**
     * Laundry approves a pending request from Housekeeping.
     */
    public function approveRequest(InventoryTransaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $item = $transaction->item;

        if ($transaction->transaction_type === 'clean_delivery') {
            if ($item->stock_quantity < $transaction->quantity) {
                return redirect()->back()->with('error', 'Insufficient available stock to approve this request.');
            }
            DB::transaction(function () use ($item, $transaction) {
                $lockedItem = LaundryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                $lockedItem->decrement('stock_quantity', $transaction->quantity);
                $lockedItem->increment('in_housekeeping_quantity', $transaction->quantity);
                $transaction->update(['status' => 'approved']);
            });
        } elseif ($transaction->transaction_type === 'dirty_collection') {
            if ($item->in_housekeeping_quantity < $transaction->quantity) {
                return redirect()->back()->with('error', 'Insufficient items in housekeeping to approve this return.');
            }
            DB::transaction(function () use ($item, $transaction) {
                $lockedItem = LaundryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                $lockedItem->decrement('in_housekeeping_quantity', $transaction->quantity);

                $isDirtyReturn = $transaction->return_condition === 'dirty'
                    || str_starts_with((string) $transaction->notes, '[Dirty]');

                if ($isDirtyReturn) {
                    $lockedItem->increment('dirty_quantity', $transaction->quantity);
                } else {
                    $lockedItem->increment('stock_quantity', $transaction->quantity);
                }

                $transaction->update(['status' => 'approved']);
            });
        } elseif ($transaction->transaction_type === 'restock') {
            if (!auth()->user()?->hasRole('admin') && !auth()->user()?->can('approve-item-modifications')) {
                abort(403, 'Only an administrator can approve stock additions.');
            }

            DB::transaction(function () use ($item, $transaction) {
                $lockedItem = LaundryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                $lockedItem->increment('stock_quantity', $transaction->quantity);
                $transaction->update(['status' => 'approved']);
            });
        }

        return redirect()->back()->with('success', 'Request approved. ' . $transaction->quantity . ' items processed.');
    }

    /**
     * Laundry (or Admin for stock additions) denies a pending request.
     */
    public function denyRequest(Request $request, InventoryTransaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        if ($transaction->transaction_type === 'restock'
            && !auth()->user()?->hasRole('admin')
            && !auth()->user()?->can('approve-item-modifications')) {
            abort(403, 'Only an administrator can reject stock additions.');
        }

        $reason = $request->input('reason') ?: $request->input('rejection_reason') ?: 'No reason given';

        $transaction->update([
            'status' => 'denied',
            'notes' => trim(($transaction->notes ? $transaction->notes . ' | ' : '') . 'Denied: ' . $reason),
        ]);

        return redirect()->back()->with('success', 'Request denied.');
    }


    /**
     * Laundry marks dirty items as clean (washed).
     */
    public function markAsClean(Request $request)
    {
        $request->validate([
            'laundry_item_id' => 'required|exists:laundry_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $item = LaundryItem::findOrFail($request->laundry_item_id);

        if ($item->dirty_quantity < $request->quantity) {
            return redirect()->back()->with('error', 'Insufficient dirty items to wash.');
        }

        $laundry = Department::where('name', 'Laundry')->first();

        DB::transaction(function () use ($item, $request, $laundry) {
            // Update item counts
            $item->decrement('dirty_quantity', $request->quantity);
            $item->increment('stock_quantity', $request->quantity);

            // Record transaction
            InventoryTransaction::create([
                'laundry_item_id' => $item->id,
                'from_department_id' => $laundry?->id,
                'to_department_id' => $laundry?->id, // Staying in Laundry
                'quantity' => $request->quantity,
                'transaction_type' => 'wash_complete',
                'status' => 'completed',
                'notes' => $request->notes,
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->back()->with('success', 'Items marked as clean successfully.');
    }

    /**
     * Restock: increase available stock quantity for an existing item.
     * Admins apply immediately; non-admin users submit a pending request for Admin approval.
     */
    public function restock(Request $request)
    {
        HousekeepingLinenSetup::ensureReady();

        $request->validate([
            'laundry_item_id' => 'required|exists:laundry_items,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $item = LaundryItem::findOrFail($request->laundry_item_id);
        $laundry = Department::where('name', 'Laundry')->first();

        if (auth()->user()?->hasRole('admin')) {
            DB::transaction(function () use ($item, $request, $laundry) {
                $lockedItem = LaundryItem::whereKey($item->id)->lockForUpdate()->firstOrFail();
                $lockedItem->increment('stock_quantity', $request->quantity);

                InventoryTransaction::create([
                    'laundry_item_id' => $item->id,
                    'from_department_id' => null,
                    'to_department_id' => $laundry?->id,
                    'quantity' => $request->quantity,
                    'transaction_type' => 'restock',
                    'status' => 'completed',
                    'notes' => $request->notes ?? 'New stock added by Admin',
                    'created_by' => Auth::id(),
                ]);
            });

            return redirect()->back()->with('success', $request->quantity . ' ' . $item->unit . ' added to ' . $item->name . ' available stock.');
        }

        InventoryTransaction::create([
            'laundry_item_id' => $item->id,
            'from_department_id' => null,
            'to_department_id' => $laundry?->id,
            'quantity' => $request->quantity,
            'transaction_type' => 'restock',
            'status' => 'pending',
            'notes' => $request->notes ?: 'Stock addition request',
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('info', 'Stock addition request for ' . $request->quantity . ' ' . $item->unit . ' of ' . $item->name . ' submitted for Admin approval.');
    }

    /**
     * Printable request report.
     */
    public function requestReport(Request $request)
    {
        $query = InventoryTransaction::with(['item', 'creator', 'fromDepartment', 'toDepartment']);

        if ($request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        if ($request->type) {
            $query->where('transaction_type', $request->type);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->get();

        return view('laundry.request-report', compact('transactions'));
    }
}
