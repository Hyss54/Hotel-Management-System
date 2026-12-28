<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Models\KitchenOrder;
use App\Models\KitchenOrderItem;
use App\Rules\PhoneNumber;
use App\Support\PhoneHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KitchenOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = KitchenOrder::with(['customer', 'booking', 'createdBy'])->latest();
        if ($request->status)
            $query->where('status', $request->status);
        $orders = $query->paginate(20)->withQueryString();
        return view('kitchen.index', compact('orders'));
    }

    public function create(Request $request)
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $bookings = Booking::where('status', 'checked_in')->with('customer')->get();
        $selectedBooking = $request->booking_id ? Booking::with('customer')->find($request->booking_id) : null;
        $foodItems = FoodItem::where('is_active', true)->orderBy('category')->orderBy('name')->get();
        return view('kitchen.create', compact('customers', 'bookings', 'selectedBooking', 'foodItems'));
    }

    public function store(Request $request)
    {
        // Determine customer: existing or new walk-in
        if ($request->customer_type === 'walkin') {
            $walkInPhoneCountry = $request->input('walk_in_phone_country');
            $request->validate([
                'walk_in_name' => 'required|string|max:255',
                'walk_in_phone' => ['nullable', 'string', new PhoneNumber($walkInPhoneCountry)],
                'items'        => 'required|array|min:1',
                'items.*.quantity'   => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);
            $normalizedWalkInPhone = PhoneHelper::normalize($request->input('walk_in_phone'), $walkInPhoneCountry);
            $walkIn = Customer::create([
                'name'      => trim($request->walk_in_name),
                'phone'     => $normalizedWalkInPhone ?: 'N/A',
                'type'      => 'individual',
                'is_active' => true,
                'notes'     => 'Walk-in customer (kitchen sale)',
            ]);
            $customerId = $walkIn->id;
        } else {
            $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'items'       => 'required|array|min:1',
                'items.*.quantity'   => 'required|integer|min:1',
                'items.*.unit_price' => 'required|numeric|min:0',
            ]);
            $customerId = $request->customer_id;
        }

        $total = 0;
        $order = KitchenOrder::create([
            'order_number' => 'KO-' . strtoupper(Str::random(8)),
            'booking_id'   => $request->booking_id ?: null,
            'customer_id'  => $customerId,
            'created_by'   => auth()->id(),
            'notes'        => $request->notes,
            'status'       => 'pending',
            'total_amount' => 0,
        ]);

        foreach ($request->items as $item) {
            $foodItemId = $item['food_item_id'] ?? null;
            $itemName = $item['item_name'] ?? null;

            if ($foodItemId && empty($itemName)) {
                $foodItem = FoodItem::find($foodItemId);
                if ($foodItem) {
                    $itemName = $foodItem->name;
                }
            }

            if (empty($itemName)) {
                $itemName = 'Food Item';
            }

            $itemTotal = $item['quantity'] * $item['unit_price'];
            $total += $itemTotal;
            KitchenOrderItem::create([
                'kitchen_order_id' => $order->id,
                'food_item_id' => $foodItemId,
                'item_name' => $itemName,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $itemTotal,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        $order->update(['total_amount' => $total]);
        $order->booking?->bill?->syncChargesFromBooking();
        return redirect()->route('kitchen.show', $order)->with('success', 'Kitchen order created.');
    }

    public function show(KitchenOrder $kitchen)
    {
        $kitchen->load(['customer', 'booking.room', 'items.foodItem', 'createdBy']);
        return view('kitchen.show', compact('kitchen'));
    }

    public function updateStatus(Request $request, KitchenOrder $kitchen)
    {
        $request->validate(['status' => 'required|in:pending,preparing,served,cancelled']);
        $kitchen->update(['status' => $request->status]);
        $kitchen->booking?->bill?->syncChargesFromBooking();
        return back()->with('success', 'Order status updated.');
    }
}
