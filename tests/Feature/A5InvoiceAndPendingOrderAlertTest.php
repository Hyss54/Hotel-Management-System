<?php

namespace Tests\Feature;

use App\Models\BarOrder;
use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\KitchenOrder;
use App\Models\LaundryOrder;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class A5InvoiceAndPendingOrderAlertTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Customer $customer;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin-alert-test@example.com',
        ]);
        $adminRole = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->admin->assignRole($adminRole);

        $this->customer = Customer::forceCreate([
            'name' => 'Festus Guest',
            'phone' => '0594044027',
            'email' => 'festus@example.com',
            'is_active' => true,
        ]);

        $roomType = RoomType::create([
            'name' => 'Standard',
            'price_per_night' => 250,
            'max_guests' => 2,
            'is_active' => true,
        ]);

        $room = Room::forceCreate([
            'room_number' => '101',
            'room_type_id' => $roomType->id,
            'status' => 'occupied',
            'is_active' => true,
        ]);

        $this->booking = Booking::forceCreate([
            'booking_number' => 'BK-TEST-01',
            'customer_id' => $this->customer->id,
            'room_id' => $room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDay()->toDateString(),
            'nights' => 1,
            'room_charge' => 250,
            'adults' => 1,
            'children' => 0,
            'status' => 'checked_in',
        ]);

        $this->actingAs($this->admin);
    }

    public function test_invoice_pdf_uses_a5_paper_size(): void
    {
        $bill = Bill::create([
            'bill_number' => 'BILL-GPH000001',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'room_charge' => 250,
            'kitchen_charge' => 0,
            'laundry_charge' => 0,
            'bar_charge' => 0,
            'other_charges' => 0,
            'discount' => 0,
            'total_amount' => 250,
            'paid_amount' => 0,
            'balance' => 250,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        $response = $this->get(route('bills.invoice', $bill));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');

        $pdfBinary = $response->getContent();

        // A5 portrait in PDF points is 419.53 x 595.28
        $this->assertStringContainsString('/MediaBox [0.000 0.000 419.530 595.280]', $pdfBinary);
        $this->assertStringContainsString('/Count 1', $pdfBinary);
    }

    public function test_checkout_warns_and_blocks_unconfirmed_checkout_when_pending_orders_exist(): void
    {
        LaundryOrder::create([
            'order_number' => 'LO-PEND01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 0,
            'status' => 'pending',
        ]);

        KitchenOrder::create([
            'order_number' => 'KO-PREP01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 120,
            'status' => 'preparing',
        ]);

        BarOrder::create([
            'order_number' => 'BO-UNLINK01',
            'booking_id' => null,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 45,
            'status' => 'pending',
        ]);

        $showResponse = $this->get(route('bookings.show', $this->booking));
        $showResponse->assertOk();
        $showResponse->assertSee('Pending Service Orders Detected (3)');
        $showResponse->assertSee('LO-PEND01');
        $showResponse->assertSee('KO-PREP01');
        $showResponse->assertSee('BO-UNLINK01');
        $showResponse->assertSee('Not linked to booking');

        // Without explicit confirmation, checkOut redirects back with warning and keeps guest checked in
        $blockedResponse = $this->post(route('bookings.check-out', $this->booking));
        $blockedResponse->assertStatus(302);
        $blockedResponse->assertSessionHas('warning');

        $this->booking->refresh();
        $this->assertEquals('checked_in', $this->booking->status);
        $this->assertNull($this->booking->bill);

        // With explicit confirmation, checkOut proceeds and reminds user
        $confirmedResponse = $this->post(route('bookings.check-out', $this->booking), [
            'confirm_pending_orders' => '1',
        ]);
        $confirmedResponse->assertRedirect(route('bookings.show', $this->booking));
        $confirmedResponse->assertSessionHas('success');
        $confirmedResponse->assertSessionHas('warning');

        $this->booking->refresh();
        $this->assertEquals('checked_out', $this->booking->status);
        $this->assertNotNull($this->booking->bill);
    }

    public function test_checkout_succeeds_directly_when_all_orders_are_completed_or_cancelled(): void
    {
        LaundryOrder::create([
            'order_number' => 'LO-DELIV01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 30,
            'status' => 'delivered',
        ]);

        KitchenOrder::create([
            'order_number' => 'KO-SERV01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 80,
            'status' => 'served',
        ]);

        BarOrder::create([
            'order_number' => 'BO-CANC01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 25,
            'status' => 'cancelled',
        ]);

        $showResponse = $this->get(route('bookings.show', $this->booking));
        $showResponse->assertOk();
        $showResponse->assertDontSee('Pending Service Orders Detected');

        $response = $this->post(route('bookings.check-out', $this->booking));
        $response->assertRedirect(route('bookings.show', $this->booking));
        $response->assertSessionHas('success');
        $response->assertSessionMissing('warning');

        $this->booking->refresh();
        $this->assertEquals('checked_out', $this->booking->status);
    }

    public function test_bill_show_and_index_alert_user_about_pending_orders_before_printing(): void
    {
        LaundryOrder::create([
            'order_number' => 'LO-INPROC01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'total_amount' => 50,
            'status' => 'in_progress',
        ]);

        $bill = Bill::create([
            'bill_number' => 'BILL-GPH000002',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $this->admin->id,
            'room_charge' => 250,
            'kitchen_charge' => 0,
            'laundry_charge' => 50,
            'bar_charge' => 0,
            'other_charges' => 0,
            'discount' => 0,
            'total_amount' => 300,
            'paid_amount' => 0,
            'balance' => 300,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        $showResponse = $this->get(route('bills.show', $bill));
        $showResponse->assertOk();
        $showResponse->assertSee('Pending Service Orders Detected (1)');
        $showResponse->assertSee('LO-INPROC01');
        $showResponse->assertSee('Pending Orders Alert Before Printing!');

        $indexResponse = $this->get(route('bills.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee('1 Pending');
        $indexResponse->assertSee('LO-INPROC01');
    }
}
