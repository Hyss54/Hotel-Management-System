<?php

namespace App\Http\Controllers;

use App\Models\FoodItem;
use App\Models\ItemModificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class FoodItemController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('view-food-menu');

        $query = FoodItem::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $categories = FoodItem::distinct()->whereNotNull('category')->pluck('category');
        $items = $query->orderBy('category')->orderBy('name')->paginate(20)->withQueryString();

        $pendingRequests = ItemModificationRequest::with('requester')
            ->where('item_type', 'food')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('kitchen.menu.index', compact('items', 'categories', 'pendingRequests'));
    }

    public function create()
    {
        Gate::authorize('manage-food-menu');
        $categories = FoodItem::distinct()->whereNotNull('category')->pluck('category');
        return view('kitchen.menu.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-food-menu');

        $request->validate([
            'name' => 'required|string|max:255|unique:food_items,name',
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $payload = [
            'name' => trim($request->name),
            'category' => $request->category ? trim($request->category) : null,
            'price' => (float) $request->price,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : true,
        ];

        // If user is Admin, apply directly
        if (auth()->user()->hasRole('admin')) {
            FoodItem::create($payload);
            return redirect()->route('food-menu.index')->with('success', 'Food menu item created successfully.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'food',
            'action' => 'create',
            'payload' => $payload,
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('food-menu.index')->with('info', 'New food item request submitted for Admin approval.');
    }

    public function show(FoodItem $foodMenu)
    {
        Gate::authorize('view-food-menu');
        return view('kitchen.menu.show', ['foodItem' => $foodMenu]);
    }

    public function edit(FoodItem $foodMenu)
    {
        $this->authorizeAction('edit-food-menu', 'manage-food-menu');
        $categories = FoodItem::distinct()->whereNotNull('category')->pluck('category');
        return view('kitchen.menu.edit', ['foodItem' => $foodMenu, 'categories' => $categories]);
    }

    public function update(Request $request, FoodItem $foodMenu)
    {
        $this->authorizeAction('edit-food-menu', 'manage-food-menu');

        $request->validate([
            'name' => 'required|string|max:255|unique:food_items,name,' . $foodMenu->id,
            'category' => 'nullable|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $payload = [
            'name' => trim($request->name),
            'category' => $request->category ? trim($request->category) : null,
            'price' => (float) $request->price,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? (bool) $request->is_active : false,
        ];

        // If user is Admin, apply directly
        if (auth()->user()->hasRole('admin')) {
            $foodMenu->update($payload);
            return redirect()->route('food-menu.index')->with('success', 'Food menu item updated successfully.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'food',
            'item_id' => $foodMenu->id,
            'action' => 'update',
            'payload' => $payload,
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('food-menu.index')->with('info', 'Food item update request submitted for Admin approval.');
    }

    public function destroy(FoodItem $foodMenu)
    {
        $this->authorizeAction('delete-food-menu', 'manage-food-menu');

        // If user is Admin, delete directly
        if (auth()->user()->hasRole('admin')) {
            $foodMenu->delete();
            return redirect()->route('food-menu.index')->with('success', 'Food menu item deleted.');
        }

        // Non-admin user: Submit request for Admin approval
        ItemModificationRequest::create([
            'item_type' => 'food',
            'item_id' => $foodMenu->id,
            'action' => 'delete',
            'payload' => ['name' => $foodMenu->name],
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);

        return redirect()->route('food-menu.index')->with('info', 'Food item deletion request submitted for Admin approval.');
    }

    public function details(FoodItem $foodItem)
    {
        Gate::authorize('view-food-menu');
        return response()->json($foodItem);
    }
}
