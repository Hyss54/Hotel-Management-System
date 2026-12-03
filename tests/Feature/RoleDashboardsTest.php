<?php

namespace Tests\Feature;

use App\Models\BarItem;
use App\Models\BarOrder;
use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\KitchenOrder;
use App\Models\LaundryOrder;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardsTest extends TestCase
{
    use RefreshDatabase;

    private Customer $customer;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->customer = Customer::create([
            'name' => 'Ama Mensah',
            'phone' => '0240001122',
            'is_active' => true,
        ]);

        $room = Room::firstOrFail();
        $room->update(['status' => 'occupied']);

        $this->booking = Booking::create([
            'booking_number' => 'BK-DASH01',
            'customer_id' => $this->customer->id,
            'room_id' => $room->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDay()->toDateString(),
            'nights' => 1,
            'room_charge' => 150,
            'adults' => 1,
            'children' => 0,
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);
    }

    public function test_super_admin_sees_executive_command_center(): void
    {
        $admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();

        Bill::create([
            'bill_number' => 'BILL-DASH01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $admin->id,
            'room_charge' => 150,
            'total_amount' => 150,
            'balance' => 150,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Super Admin Command Center');
        $response->assertSee('Occupancy Rate');
        $response->assertSee('Pending Approvals');
        $response->assertSee('Receivables Due');
        $response->assertSee('Room Status Matrix');
        $response->assertSee('Active Cashier Shifts');
        $response->assertSee('Recent System Activity');
    }

    public function test_kitchen_user_sees_kitchen_dashboard_without_admin_financials(): void
    {
        $kitchenUser = User::factory()->create();
        $kitchenUser->assignRole('kitchen');

        KitchenOrder::create([
            'order_number' => 'KO-DASH01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $kitchenUser->id,
            'total_amount' => 60,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($kitchenUser)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Kitchen Operations');
        $response->assertSee('Active Orders Queue');
        $response->assertSee('KO-DASH01');
        $response->assertSee('Food Menu');
        $response->assertDontSee('Super Admin Command Center');
        $response->assertDontSee('Occupancy Rate');
        $response->assertDontSee('Receivables Due');
        $response->assertDontSee('Active Cashier Shifts');
    }

    public function test_bar_user_sees_bar_dashboard_and_low_stock_alerts(): void
    {
        $barUser = User::factory()->create();
        $barUser->assignRole('bar');

        BarItem::create([
            'name' => 'Club Beer',
            'price' => 20,
            'stock_quantity' => 2,
            'is_active' => true,
        ]);

        BarOrder::create([
            'order_number' => 'BO-DASH01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $barUser->id,
            'total_amount' => 40,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($barUser)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Bar Operations');
        $response->assertSee('BO-DASH01');
        $response->assertSee('Club Beer');
        $response->assertSee('Stock &amp; Expiry Alerts', false);
        $response->assertDontSee('Occupancy Rate');
        $response->assertDontSee('Active Cashier Shifts');
    }

    public function test_laundry_user_sees_laundry_dashboard_only(): void
    {
        $laundryUser = User::factory()->create();
        $laundryUser->assignRole('laundry');

        LaundryOrder::create([
            'order_number' => 'LO-DASH01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $laundryUser->id,
            'total_amount' => 30,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($laundryUser)->get(route('dashboard'));
        $response->assertOk();
        $response->assertSee('Laundry Operations');
        $response->assertSee('LO-DASH01');
        $response->assertSee('Housekeeping Linen Requests');
        $response->assertDontSee('Occupancy Rate');
        $response->assertDontSee('Active Cashier Shifts');
    }

    public function test_front_desk_user_redirects_to_portal_with_checked_in_and_pending_badges(): void
    {
        $frontDesk = User::factory()->create();
        $frontDesk->assignRole('front_desk');

        LaundryOrder::create([
            'order_number' => 'LO-FD01',
            'booking_id' => $this->booking->id,
            'customer_id' => $this->customer->id,
            'created_by' => $frontDesk->id,
            'total_amount' => 25,
            'status' => 'pending',
        ]);

        $redirect = $this->actingAs($frontDesk)->get(route('dashboard'));
        $redirect->assertRedirect(route('frontdesk.index'));

        $portal = $this->actingAs($frontDesk)->get(route('frontdesk.index'));
        $portal->assertOk();
        $portal->assertSee('Checked-In Guests (1)');
        $portal->assertSee('Reserved Arrivals (0)');
        $portal->assertSee('Ama Mensah');
        $portal->assertSee('1 Pending');
    }
}
