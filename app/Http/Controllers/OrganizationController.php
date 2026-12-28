<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Rules\PhoneNumber;
use App\Support\PhoneHelper;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $this->authorizeAction('view-customers', null, 'admin|management|front_desk');
        $organizations = Organization::withCount('customers')->paginate(20);
        return view('organizations.index', compact('organizations'));
    }

    public function create()
    {
        $this->authorizeAction('manage-customers', null, 'admin|management|front_desk');
        return view('organizations.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAction('manage-customers', null, 'admin|management|front_desk');
        $phoneCountry = $request->input('phone_country');

        $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'phone' => ['required', 'string', new PhoneNumber($phoneCountry)],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $data = $request->except(['phone_country']);
        $data['phone'] = PhoneHelper::normalize($request->input('phone'), $phoneCountry) ?? $request->input('phone');

        Organization::create($data);

        return redirect()->route('organizations.index')
            ->with('success', 'Organization registered successfully.');
    }

    public function show(Organization $organization)
    {
        $this->authorizeAction('view-customers', null, 'admin|management|front_desk');
        $organization->load([
            'customers' => function ($query) {
                $query->latest();
            }
        ]);
        return view('organizations.show', compact('organization'));
    }

    public function edit(Organization $organization)
    {
        $this->authorizeAction('edit-customers', 'manage-customers', 'admin|management|front_desk');
        return view('organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $this->authorizeAction('edit-customers', 'manage-customers', 'admin|management|front_desk');
        $phoneCountry = $request->input('phone_country');

        $request->validate([
            'name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'phone' => ['required', 'string', new PhoneNumber($phoneCountry)],
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $data = $request->except(['phone_country']);
        $data['phone'] = PhoneHelper::normalize($request->input('phone'), $phoneCountry) ?? $request->input('phone');

        $organization->update($data);

        return redirect()->route('organizations.show', $organization)
            ->with('success', 'Organization updated successfully.');
    }

    public function receipt(Organization $organization)
    {
        $this->authorizeAction('view-customers', null, 'admin|management|front_desk');
        $organization->load([
            'customers.bookings' => function ($query) {
                $query->whereIn('status', ['checked_out', 'checked_in'])
                    ->with(['room.roomType', 'bill.payments']);
            }
        ]);

        $bookings = collect();
        foreach ($organization->customers as $customer) {
            foreach ($customer->bookings as $booking) {
                if ($booking->bill) { // Only aggregate bookings that have a bill generated
                    $bookings->push($booking);
                }
            }
        }

        $totalRoomCharge = $bookings->sum(fn($b) => $b->bill->room_charge);
        $totalKitchenCharge = $bookings->sum(fn($b) => $b->bill->kitchen_charge);
        $totalLaundryCharge = $bookings->sum(fn($b) => $b->bill->laundry_charge);
        $totalBarCharge = $bookings->sum(fn($b) => $b->bill->bar_charge);
        $totalOtherCharges = $bookings->sum(fn($b) => $b->bill->other_charges);
        $totalDiscount = $bookings->sum(fn($b) => $b->bill->discount);

        $grandTotal = $bookings->sum(fn($b) => $b->bill->total_amount);
        $totalPaid = $bookings->sum(fn($b) => $b->bill->paid_amount);
        $balance = $bookings->sum(fn($b) => $b->bill->balance);

        return view('organizations.receipt', compact(
            'organization',
            'bookings',
            'totalRoomCharge',
            'totalKitchenCharge',
            'totalLaundryCharge',
            'totalBarCharge',
            'totalOtherCharges',
            'totalDiscount',
            'grandTotal',
            'totalPaid',
            'balance'
        ));
    }

    public function destroy(Organization $organization)
    {
        $this->authorizeAction('delete-customers', 'manage-customers', 'admin|management|front_desk');
        $organization->delete();
        return redirect()->route('organizations.index')->with('success', 'Organization deleted.');
    }
}
