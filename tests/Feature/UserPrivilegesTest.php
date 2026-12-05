<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Department;
use App\Models\FoodItem;
use App\Models\LaundryItem;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPrivilegesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
    }

    public function test_create_user_page_lists_system_privileges_including_edit_and_delete(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.create'));

        $response->assertOk();
        $response->assertSee('System Privileges &amp; Access Control', false);
        $response->assertSee('Edit Bookings');
        $response->assertSee('Delete / Cancel Bookings');
        $response->assertSee('Edit Guests &amp; Organizations', false);
        $response->assertSee('Delete Guests &amp; Organizations', false);
        $response->assertSee('Edit Laundry &amp; Linen Items', false);
        $response->assertSee('Delete Laundry &amp; Linen Items', false);
        $response->assertSee('Edit Staff Users &amp; Privileges', false);
        $response->assertSee('Delete Staff Users');
        $response->assertSee('Clear Audit Logs');
        $response->assertSee('View Cashier Shifts &amp; Drawers', false);
        $response->assertSee('Open &amp; Close Cashier Shifts', false);
        $response->assertSee('+ All Edit');
        $response->assertSee('+ All Delete');
    }

    public function test_created_user_can_edit_when_granted_edit_privilege_but_cannot_delete_without_delete_privilege(): void
    {
        $frontDeskDept = Department::where('name', 'Front Desk')->firstOrFail();

        $createResponse = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'Front Desk Editor',
            'email' => 'editor@goldplushotel.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'department_id' => $frontDeskDept->id,
            'role' => 'front_desk',
            'permissions_configured' => '1',
            'permissions' => [
                'view-dashboard',
                'view-bookings',
                'view-customers',
                'edit-customers',
                'view-food-menu',
                'edit-food-menu',
            ],
        ]);

        $createResponse->assertRedirect(route('users.index'));

        $staffUser = User::where('email', 'editor@goldplushotel.com')->firstOrFail();
        $this->assertTrue($staffUser->has_custom_permissions);
        $this->assertTrue($staffUser->can('edit-customers'));
        $this->assertFalse($staffUser->can('delete-customers'));
        $this->assertFalse($staffUser->can('delete-bookings'));

        $customer = Customer::create([
            'name' => 'Kofi Mensah',
            'phone' => '0241112233',
            'type' => 'individual',
            'is_active' => true,
        ]);

        $room = Room::firstOrFail();
        $booking = Booking::create([
            'booking_number' => 'BK-PRIV01',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => now()->addDay()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
            'nights' => 1,
            'room_charge' => 100,
            'adults' => 1,
            'status' => 'reserved',
        ]);

        $foodItem = FoodItem::create([
            'name' => 'Jollof Rice',
            'category' => 'Main',
            'price' => 50,
            'is_active' => true,
        ]);

        // Edit customer IS allowed
        $this->actingAs($staffUser)
            ->get(route('customers.edit', $customer))
            ->assertOk();

        $this->actingAs($staffUser)
            ->put(route('customers.update', $customer), [
                'name' => 'Kofi Mensah Updated',
                'phone' => '0241112233',
                'type' => 'individual',
            ])
            ->assertRedirect(route('customers.show', $customer));

        $this->assertEquals('Kofi Mensah Updated', $customer->fresh()->name);

        // Delete customer, booking, and food item are FORBIDDEN (403)
        $this->actingAs($staffUser)
            ->delete(route('customers.destroy', $customer))
            ->assertStatus(403);

        $this->actingAs($staffUser)
            ->delete(route('bookings.destroy', $booking))
            ->assertStatus(403);

        $this->actingAs($staffUser)
            ->delete(route('food-menu.destroy', $foodItem))
            ->assertStatus(403);

        $this->assertDatabaseHas('customers', ['id' => $customer->id]);
        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'reserved']);
        $this->assertDatabaseHas('food_items', ['id' => $foodItem->id]);

        // UI hides Delete button when delete-food-menu is not granted, keeps Edit button
        $this->actingAs($staffUser)
            ->get(route('food-menu.index'))
            ->assertOk()
            ->assertSee(route('food-menu.edit', $foodItem))
            ->assertDontSee('Delete Menu Item');
    }

    public function test_admin_can_update_user_privileges_to_allow_delete_and_revoke_edit(): void
    {
        $laundryDept = Department::where('name', 'Laundry')->firstOrFail();

        $laundryUser = User::factory()->create([
            'department_id' => $laundryDept->id,
            'is_active' => true,
        ]);
        $laundryUser->assignRole('laundry');

        $updateResponse = $this->actingAs($this->admin)->put(route('users.update', $laundryUser), [
            'name' => $laundryUser->name,
            'email' => $laundryUser->email,
            'department_id' => $laundryDept->id,
            'role' => 'laundry',
            'is_active' => '1',
            'permissions_configured' => '1',
            'permissions' => [
                'view-dashboard',
                'view-laundry-items',
                'delete-laundry-items',
            ],
        ]);

        $updateResponse->assertRedirect(route('users.index'));
        $laundryUser->refresh();

        $this->assertTrue($laundryUser->has_custom_permissions);
        $this->assertFalse($laundryUser->can('edit-laundry-items'));
        $this->assertTrue($laundryUser->can('delete-laundry-items'));

        $item = LaundryItem::create([
            'name' => 'Spare Pillowcase',
            'stock_quantity' => 10,
            'unit' => 'pcs',
            'min_stock_level' => 2,
            'is_active' => true,
        ]);

        // Edit is blocked (403)
        $this->actingAs($laundryUser)
            ->get(route('laundry-items.edit', $item))
            ->assertStatus(403);

        $this->actingAs($laundryUser)
            ->put(route('laundry-items.update', $item), [
                'name' => 'Changed',
                'stock_quantity' => 5,
                'unit' => 'pcs',
                'min_stock_level' => 2,
            ])
            ->assertStatus(403);

        // Delete is allowed
        $this->actingAs($laundryUser)
            ->delete(route('laundry-items.destroy', $item))
            ->assertRedirect(route('laundry-items.index'));

        $this->assertDatabaseMissing('laundry_items', ['id' => $item->id]);
    }
}
