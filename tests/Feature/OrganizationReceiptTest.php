<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Organization;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationReceiptTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
    }

    public function test_aggregated_receipt_renders_resized_logo_and_arranged_breakdown(): void
    {
        $org = Organization::create([
            'name' => 'Acme Holdings Ltd',
            'registration_number' => 'GH-REG-9988',
            'phone' => '+233241234567',
            'email' => 'billing@acme.example',
            'address' => 'Plot 12, Ring Road, Accra',
            'notes' => 'Net 14 corporate account',
            'is_active' => true,
        ]);

        $guest = Customer::create([
            'name' => 'Kwame Boateng',
            'phone' => '+233501112222',
            'type' => 'organization',
            'organization_id' => $org->id,
            'is_active' => true,
        ]);

        $room = Room::firstOrFail();
        $booking = Booking::create([
            'booking_number' => 'BK-ORG-001',
            'customer_id' => $guest->id,
            'room_id' => $room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => now()->subDays(2)->toDateString(),
            'check_out_date' => now()->toDateString(),
            'nights' => 2,
            'room_charge' => 500.00,
            'adults' => 1,
            'children' => 0,
            'status' => 'checked_out',
        ]);

        $bill = Bill::create([
            'bill_number' => 'INV-ORG-001',
            'booking_id' => $booking->id,
            'customer_id' => $guest->id,
            'room_charge' => 500.00,
            'kitchen_charge' => 120.00,
            'bar_charge' => 45.00,
            'laundry_charge' => 35.00,
            'other_charges' => 10.00,
            'discount' => 20.00,
            'total_amount' => 690.00,
            'paid_amount' => 400.00,
            'balance' => 290.00,
            'status' => 'partial',
            'issued_at' => now(),
        ]);

        Payment::create([
            'bill_id' => $bill->id,
            'received_by' => $this->admin->id,
            'amount' => 400.00,
            'method' => 'bank_transfer',
            'reference' => 'TRX-ORG-001',
            'paid_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('organizations.receipt', $org));

        $response->assertOk()
            ->assertSee('receipt-logo', false)
            ->assertSee('height: 60px;', false)
            ->assertDontSee('h-16 w-auto', false)
            ->assertSee('GOLD PLUS HOTEL')
            ->assertSee('Abuakwa, Housing Road, Kumasi, Ashanti Region')
            ->assertDontSee('123 Hotel Avenue, City, Country')
            ->assertSee('Acme Holdings Ltd')
            ->assertSee('GH-REG-9988')
            ->assertSee('PARTIAL')
            ->assertSee('Kwame Boateng')
            ->assertSee('INV-ORG-001')
            ->assertSee('690.00')
            ->assertSee('400.00')
            ->assertSee('290.00')
            ->assertSee('Net 14 corporate account')
            ->assertSee('Authorized Signature')
            ->assertSee('Received / Acknowledged By');
    }

    public function test_aggregated_receipt_handles_organization_with_no_bills(): void
    {
        $org = Organization::create([
            'name' => 'New Corp Ltd',
            'phone' => '+233201234567',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('organizations.receipt', $org))
            ->assertOk()
            ->assertSee('New Corp Ltd')
            ->assertSee('NO BILLS')
            ->assertSee('No billed bookings found for this organization.');
    }
}
