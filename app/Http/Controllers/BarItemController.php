<?php

namespace App\Http\Controllers;

use App\Models\BarItem;
use App\Models\ItemModificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BarItemController extends Controller
{
    public function index()
    {
        Gate::authorize('view-bar-items');

        // Sort: expired first, then expiring soon, then the rest (by name)
        $items = BarItem::orderBy('name')->get()->sortByDesc(function ($item) {
            if ($item->isExpired())
                return 2;
            if ($item->isExpiringSoon())
                return 1;
            return 0;
        })->values();

        $pendingRequests = ItemModificationRequest::with('requester')
            ->where('item_type', 'bar')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('bar.items.index', compact('items', 'pendingRequests'));
    }

    public function create()
    {
        $this->authorizeBarInventoryManagement();
        return view('bar.items.create');
    }

    public function store(Request $request)
    {
        $this->authorizeBarInventoryManagement();

        $request->validate([
            'name' => 'required|string|max:255|unique:bar_items',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'expiry_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $payload = [
            'name' => trim($request->name),
            'price' => (float) $request->price,
            'stock_quantity' => (int) $request->stock_quantity,
            'description' => $request->description,
            'expiry_date' => $request->expiry_date,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ];

        // If user is Admin, apply directly
        if (auth()->user()->hasRole('admin')) {
            BarItem::create($payload);
            return redirect()->route('bar-items.index')->with('success', 'Bar item added successfully.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'bar',
            'action' => 'create',
            'payload' => $payload,
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('bar-items.index')->with('info', 'New bar inventory item request submitted for Admin approval.');
    }

    public function edit(BarItem $barItem)
    {
        $this->authorizeBarInventoryManagement();
        return view('bar.items.edit', compact('barItem'));
    }

    public function show(BarItem $barItem)
    {
        Gate::authorize('view-bar-items');
        return view('bar.items.show', compact('barItem'));
    }

    public function update(Request $request, BarItem $barItem)
    {
        $this->authorizeBarInventoryManagement();

        $request->validate([
            'name' => 'required|string|max:255|unique:bar_items,name,' . $barItem->id,
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'expiry_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $payload = [
            'name' => trim($request->name),
            'price' => (float) $request->price,
            'stock_quantity' => (int) $request->stock_quantity,
            'description' => $request->description,
            'expiry_date' => $request->expiry_date,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : false,
        ];

        // If user is Admin, apply directly
        if (auth()->user()->hasRole('admin')) {
            $barItem->update($payload);
            return redirect()->route('bar-items.index')->with('success', 'Bar item updated successfully.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'bar',
            'item_id' => $barItem->id,
            'action' => 'update',
            'payload' => $payload,
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('bar-items.index')->with('info', 'Bar item update request submitted for Admin approval.');
    }

    public function details(BarItem $barItem)
    {
        Gate::authorize('view-bar-items');
        return response()->json($barItem);
    }

    public function destroy(BarItem $barItem)
    {
        $this->authorizeBarInventoryManagement();

        // If user is Admin, delete directly
        if (auth()->user()->hasRole('admin')) {
            $barItem->delete();
            return redirect()->route('bar-items.index')->with('success', 'Bar item deleted.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'bar',
            'item_id' => $barItem->id,
            'action' => 'delete',
            'payload' => ['name' => $barItem->name],
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('bar-items.index')->with('info', 'Bar item deletion request submitted for Admin approval.');
    }

    private function authorizeBarInventoryManagement(): void
    {
        $user = auth()->user();
        if (!$user || (!$user->can('manage-bar-items') && !$user->hasRole('front_desk'))) {
            abort(403, 'Unauthorized to manage bar inventory.');
        }
    }
}
