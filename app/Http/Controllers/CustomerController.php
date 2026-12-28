<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Organization;
use App\Rules\PhoneNumber;
use App\Support\PhoneHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeAction('view-customers', null, 'admin|management|front_desk');
        $query = Customer::with('organization')->latest();
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('phone', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        $customers = $query->paginate(20)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function create(Request $request)
    {
        $this->authorizeAction('manage-customers', null, 'admin|management|front_desk');
        $organizations = Organization::where('is_active', true)->orderBy('name')->get();
        $selectedOrganizationId = $request->organization_id;
        return view('customers.create', compact('organizations', 'selectedOrganizationId'));
    }

    public function store(Request $request)
    {
        $this->authorizeAction('manage-customers', null, 'admin|management|front_desk');
        $phoneCountry = $request->input('phone_country');
        $iceCountry = $request->input('emergency_contact_phone_country');

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', new PhoneNumber($phoneCountry)],
            'email' => 'nullable|email',
            'type' => 'required|in:individual,organization',
            'organization_id' => 'nullable|exists:organizations,id',
            'id_number' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => ['nullable', 'string', new PhoneNumber($iceCountry)],
        ]);

        $normalizedPhone = PhoneHelper::normalize($request->input('phone'), $phoneCountry);
        $normalizedIce = PhoneHelper::normalize($request->input('emergency_contact_phone'), $iceCountry);

        // Warn receptionist if a guest with the same normalized phone already exists
        if (!$request->boolean('allow_duplicate')) {
            $duplicate = PhoneHelper::findDuplicateCustomer($normalizedPhone, $phoneCountry);
            if ($duplicate) {
                return back()
                    ->withInput()
                    ->with('duplicate_customer', [
                        'id' => $duplicate->id,
                        'name' => $duplicate->name,
                        'phone' => $duplicate->phone,
                        'url' => route('customers.show', $duplicate),
                    ]);
            }
        }

        $data = $request->except(['phone_country', 'emergency_contact_phone_country', 'allow_duplicate']);
        $data['phone'] = $normalizedPhone ?? $request->input('phone');
        $data['emergency_contact_phone'] = $normalizedIce;

        Customer::create($data);
        return redirect()->route('customers.index')->with('success', 'Customer registered successfully.');
    }

    public function checkPhone(Request $request): JsonResponse
    {
        $phone = (string) $request->query('phone', '');
        $country = $request->query('country');
        $ignoreId = $request->query('ignore_id') ? (int) $request->query('ignore_id') : null;

        if (trim($phone) === '') {
            return response()->json([
                'valid' => false,
                'normalized' => null,
                'exists' => false,
                'customer' => null,
            ]);
        }

        $validation = PhoneHelper::validate($phone, $country);
        $duplicate = $validation['valid']
            ? PhoneHelper::findDuplicateCustomer($validation['normalized'], $country, $ignoreId)
            : null;

        $canViewCustomer = $request->user()?->canPerformAction('view-customers', null, 'admin|management|front_desk') ?? false;

        return response()->json([
            'valid' => $validation['valid'],
            'normalized' => $validation['normalized'],
            'exists' => $duplicate !== null,
            'customer' => $duplicate ? [
                'id' => $duplicate->id,
                'name' => $duplicate->name,
                'phone' => $duplicate->phone,
                'type' => $duplicate->type,
                'url' => $canViewCustomer ? route('customers.show', $duplicate) : null,
            ] : null,
        ]);
    }

    public function show(Customer $customer)
    {
        $this->authorizeAction('view-customers', null, 'admin|management|front_desk');
        $customer->load(['organization', 'bookings.room.roomType', 'bills.payments']);
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $this->authorizeAction('edit-customers', 'manage-customers', 'admin|management|front_desk');
        $organizations = Organization::where('is_active', true)->get();
        return view('customers.edit', compact('customer', 'organizations'));
    }

    public function update(Request $request, Customer $customer)
    {
        $this->authorizeAction('edit-customers', 'manage-customers', 'admin|management|front_desk');
        $phoneCountry = $request->input('phone_country');
        $iceCountry = $request->input('emergency_contact_phone_country');

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', new PhoneNumber($phoneCountry)],
            'email' => 'nullable|email',
            'type' => 'required|in:individual,organization',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => ['nullable', 'string', new PhoneNumber($iceCountry)],
        ]);

        $data = $request->except(['phone_country', 'emergency_contact_phone_country', 'allow_duplicate']);
        $data['phone'] = PhoneHelper::normalize($request->input('phone'), $phoneCountry) ?? $request->input('phone');
        $data['emergency_contact_phone'] = PhoneHelper::normalize($request->input('emergency_contact_phone'), $iceCountry);

        $customer->update($data);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $this->authorizeAction('delete-customers', 'manage-customers', 'admin|management|front_desk');
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }
}
