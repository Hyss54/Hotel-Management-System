<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\HousekeepingTask;
use App\Services\PendingOrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAction('view-bookings', null, 'admin|management|front_desk');
        $query = Booking::with(['customer', 'room.roomType'])->latest();
        if ($request->status)
            $query->where('status', $request->status);
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('booking_number', 'like', "%{$request->search}%")
                    ->orWhereHas('customer', fn($q2) => $q2->where('name', 'like', "%{$request->search}%"));
            });
        }
        $bookings = $query->paginate(20)->withQueryString();
        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $this->authorizeAction('manage-bookings', null, 'admin|management|front_desk');
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $rooms = Room::with('roomType')->where('status', 'available')->where('is_active', true)->get();
        $roomTypes = RoomType::where('is_active', true)->get();
        return view('bookings.create', compact('customers', 'rooms', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $this->authorizeAction('manage-bookings', null, 'admin|management|front_desk');
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'adults' => 'required|integer|min:1',
        ]);

        $checkIn = \Carbon\Carbon::parse($request->check_in_date);
        $checkOut = \Carbon\Carbon::parse($request->check_out_date);
        $nights = $checkIn->diffInDays($checkOut);

        try {
            $booking = \Illuminate\Support\Facades\DB::transaction(function () use ($request, $nights) {
                // Lock room record for update to prevent concurrent double-booking race condition
                $room = Room::where('id', $request->room_id)->lockForUpdate()->firstOrFail();

                if (!$room->is_active) {
                    throw new \Exception('Selected room is currently inactive.');
                }

                // Validate date overlap against existing active bookings under lock
                $hasOverlap = Booking::overlapping($room->id, $request->check_in_date, $request->check_out_date)->lockForUpdate()->exists();
                if ($hasOverlap) {
                    throw new \Exception('Selected room is already reserved/occupied for the chosen date range.');
                }

                $roomCharge = $room->roomType->price_per_night * $nights;

                // Determine if the guest should be checked in immediately
                $checkInNow = $request->boolean('check_in_now');

                $booking = Booking::create([
                    'booking_number' => 'BK-' . strtoupper(Str::random(8)),
                    'customer_id' => $request->customer_id,
                    'room_id' => $room->id,
                    'created_by' => auth()->id(),
                    'check_in_date' => $request->check_in_date,
                    'check_out_date' => $request->check_out_date,
                    'nights' => $nights,
                    'room_charge' => $roomCharge,
                    'adults' => $request->adults,
                    'children' => $request->children ?? 0,
                    'status' => $checkInNow ? 'checked_in' : 'reserved',
                    'checked_in_at' => $checkInNow ? now() : null,
                    'special_requests' => $request->special_requests,
                ]);

                // If checking in immediately, mark the room as occupied
                if ($checkInNow) {
                    $room->update(['status' => 'occupied']);
                }

                return $booking;
            });
        } catch (\Exception $e) {
            return back()->withErrors(['room_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking, PendingOrderService $pendingOrderService)
    {
        $this->authorizeAction('view-bookings', null, 'admin|management|front_desk');
        $booking->load(['customer.organization', 'room.roomType', 'kitchenOrders.items', 'laundryOrders.items', 'barOrders.items', 'bill.payments', 'createdBy']);
        $pendingOrders = $pendingOrderService->forBooking($booking);
        $nextReservation = Booking::with('customer')
            ->where('room_id', $booking->room_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['reserved', 'checked_in'])
            ->whereDate('check_in_date', '>=', $booking->check_in_date->format('Y-m-d'))
            ->orderBy('check_in_date')
            ->first();

        return view('bookings.show', compact('booking', 'pendingOrders', 'nextReservation'));
    }

    public function extendStay(Request $request, Booking $booking)
    {
        $this->authorizeAction('edit-bookings', 'manage-bookings', 'admin|management|front_desk');

        if (!in_array($booking->status, ['reserved', 'checked_in'])) {
            return back()->with('error', 'Only reserved or checked-in bookings can have their stay updated.');
        }

        if ($booking->bill()->exists()) {
            return back()->with('error', 'Cannot modify stay dates after a bill has been generated.');
        }

        $checkInDate = $booking->check_in_date->copy()->startOfDay();

        $request->validate([
            'check_out_date' => ['required', 'date', 'after:' . $checkInDate->format('Y-m-d')],
        ]);

        $newCheckOut = \Carbon\Carbon::parse($request->check_out_date)->startOfDay();
        $oldCheckOut = $booking->check_out_date->copy()->startOfDay();

        if ($newCheckOut->equalTo($oldCheckOut)) {
            return back()->with('info', 'Check-out date is unchanged.');
        }

        $newNights = (int) $checkInDate->diffInDays($newCheckOut);

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($booking, $newCheckOut, $newNights) {
                $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

                if (!in_array($lockedBooking->status, ['reserved', 'checked_in'])) {
                    throw new \Exception('Only reserved or checked-in bookings can have their stay updated.');
                }

                if ($lockedBooking->bill()->exists()) {
                    throw new \Exception('Cannot modify stay dates after a bill has been generated.');
                }

                $room = Room::with('roomType')->where('id', $lockedBooking->room_id)->lockForUpdate()->firstOrFail();

                $conflictingBooking = Booking::overlapping(
                    $room->id,
                    $lockedBooking->check_in_date->format('Y-m-d'),
                    $newCheckOut->format('Y-m-d'),
                    $lockedBooking->id
                )->lockForUpdate()->with('customer')->first();

                if ($conflictingBooking) {
                    throw new \Exception(
                        'Cannot extend stay: Room ' . $room->room_number .
                        ' is already reserved for ' . ($conflictingBooking->customer->name ?? 'another guest') .
                        ' from ' . $conflictingBooking->check_in_date->format('M d, Y') .
                        ' to ' . $conflictingBooking->check_out_date->format('M d, Y') . '.'
                    );
                }

                $newRoomCharge = round((float) $room->roomType->price_per_night * $newNights, 2);

                $lockedBooking->update([
                    'check_out_date' => $newCheckOut->format('Y-m-d'),
                    'nights' => $newNights,
                    'room_charge' => $newRoomCharge,
                ]);
            });
        } catch (\Exception $e) {
            return back()->withErrors(['check_out_date' => $e->getMessage()])->withInput();
        }

        $actionLabel = $newCheckOut->gt($oldCheckOut) ? 'extended' : 'updated';

        return redirect()->route('bookings.show', $booking)->with(
            'success',
            "Stay {$actionLabel} to {$newCheckOut->format('M d, Y')} ({$newNights} night(s)). Room charges updated automatically."
        );
    }

    public function checkIn(Booking $booking)
    {
        $this->authorizeAction('manage-bookings', null, 'admin|management|front_desk');
        if ($booking->status !== 'reserved') {
            return back()->with('error', 'Only reserved bookings can be checked in.');
        }
        $booking->update(['status' => 'checked_in', 'checked_in_at' => now()]);
        $booking->room->update(['status' => 'occupied']);
        return back()->with('success', 'Guest checked in successfully.');
    }

    public function checkOut(Request $request, Booking $booking, PendingOrderService $pendingOrderService)
    {
        $this->authorizeAction('manage-bookings', 'update-housekeeping-status', 'admin|management|front_desk');
        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Only checked-in bookings can be checked out.');
        }

        $pendingOrders = $pendingOrderService->forBooking($booking);
        if (!empty($pendingOrders) && !$request->boolean('confirm_pending_orders')) {
            return back()->with(
                'warning',
                'Alert: This guest has pending/incomplete orders (' . $pendingOrderService->summarize($pendingOrders) . '). Please complete or cancel them before check-out.'
            );
        }

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($booking) {
                $booking->update([
                    'status' => 'checked_out',
                    'checked_out_at' => now()
                ]);

                // Mark room as dirty and schedule cleaning
                $booking->room->update(['status' => 'dirty']);

                HousekeepingTask::create([
                    'room_id' => $booking->room_id,
                    'task_type' => 'Check-out Cleaning',
                    'status' => 'pending',
                    'created_by' => auth()->id() ?? 1,
                    'notes' => 'Automatic task created upon check-out of ' . $booking->booking_number,
                ]);

                // Auto-generate bill if not existing
                if (!$booking->bill) {
                    $kitchenTotal = $booking->kitchenOrders()->where('status', '!=', 'cancelled')->sum('total_amount');
                    $laundryTotal = $booking->laundryOrders()->where('status', '!=', 'cancelled')->sum('total_amount');
                    $barTotal = $booking->barOrders()->where('status', '!=', 'cancelled')->sum('total_amount');
                    $total = $booking->room_charge + $kitchenTotal + $laundryTotal + $barTotal;

                    Bill::create([
                        'bill_number' => Bill::generateBillNumber(),
                        'booking_id' => $booking->id,
                        'customer_id' => $booking->customer_id,
                        'created_by' => auth()->id() ?? 1,
                        'room_charge' => $booking->room_charge,
                        'kitchen_charge' => $kitchenTotal,
                        'laundry_charge' => $laundryTotal,
                        'bar_charge' => $barTotal,
                        'total_amount' => $total,
                        'balance' => $total,
                        'status' => 'issued',
                        'issued_at' => now(),
                    ]);
                }
            });

            $redirect = redirect()->route('bookings.show', $booking)
                ->with('success', 'Guest checked out successfully. Bill generated and room marked for cleaning.');

            if (!empty($pendingOrders)) {
                $redirect->with(
                    'warning',
                    'Reminder: Guest still has uncompleted orders (' . $pendingOrderService->summarize($pendingOrders) . ').'
                );
            }

            return $redirect;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Checkout failed for booking ' . $booking->id . ': ' . $e->getMessage());
            return back()->with('error', 'An error occurred during checkout: ' . $e->getMessage());
        }
    }

    public function destroy(Booking $booking)
    {
        $this->authorizeAction('delete-bookings', 'manage-bookings', 'admin|management|front_desk');
        if (in_array($booking->status, ['checked_in', 'checked_out'])) {
            return back()->with('error', 'Cannot cancel an active booking.');
        }
        $booking->update(['status' => 'cancelled']);
        return redirect()->route('bookings.index')->with('success', 'Booking cancelled.');
    }
}
