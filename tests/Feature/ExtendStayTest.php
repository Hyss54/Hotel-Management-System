<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtendStayTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected RoomType $roomType;
    protected Room $room;
    protected Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();

        $this->roomType = RoomType::where('name', 'Deluxe')->firstOrFail();
        $this->room = Room::where('room_number', '204')->firstOrFail();

        $this->customer = Customer::create([
            'name' => 'DES TOM',
            'phone' => '0504295350',
            'type' => 'individual',
            'is_active' => true,
        ]);
    }

    public function test_checked_in_guest_can_extend_stay_and_updates_nights_and_room_charge(): void
    {
        $checkIn = now()->subDays(2)->startOfDay();
        $originalCheckOut = now()->startOfDay();
        $newCheckOut = now()->addDays(2)->startOfDay();

        $booking = Booking::create([
            'booking_number' => 'BK-EXTEND01',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $originalCheckOut->format('Y-m-d'),
            'nights' => 2,
            'room_charge' => 300.00,
            'adults' => 1,
            'children' => 0,
            'status' => 'checked_in',
            'checked_in_at' => $checkIn,
        ]);
        $this->room->update(['status' => 'occupied']);

        $showBefore = $this->actingAs($this->admin)->get(route('bookings.show', $booking));
        $showBefore->assertOk();
        $showBefore->assertSee('Extend Stay');
        $showBefore->assertSee('2 Night(s)');
        $showBefore->assertSee('GH₵300.00');

        $response = $this->actingAs($this->admin)->patch(route('bookings.extend', $booking), [
            'check_out_date' => $newCheckOut->format('Y-m-d'),
        ]);

        $response->assertRedirect(route('bookings.show', $booking));
        $response->assertSessionHas('success');

        $booking->refresh();
        $this->assertEquals($newCheckOut->format('Y-m-d'), $booking->check_out_date->format('Y-m-d'));
        $this->assertEquals(4, $booking->nights);
        $this->assertEquals('600.00', number_format((float) $booking->room_charge, 2, '.', ''));
        $this->assertEquals('checked_in', $booking->status);
        $this->assertNull($booking->bill);

        $showAfter = $this->actingAs($this->admin)->get(route('bookings.show', $booking));
        $showAfter->assertOk();
        $showAfter->assertSee('4 Night(s)');
        $showAfter->assertSee('GH₵600.00');
        $showAfter->assertSee($newCheckOut->format('M d, Y'));

        // Checking out after extending stay generates the bill with the updated room charge
        $this->actingAs($this->admin)->post(route('bookings.check-out', $booking))
            ->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertEquals('checked_out', $booking->status);
        $this->assertNotNull($booking->bill);
        $this->assertEquals('600.00', number_format((float) $booking->bill->room_charge, 2, '.', ''));
        $this->assertEquals('600.00', number_format((float) $booking->bill->total_amount, 2, '.', ''));
    }

    public function test_cannot_extend_stay_into_overlapping_reservation(): void
    {
        $checkIn = now()->subDays(1)->startOfDay();
        $originalCheckOut = now()->addDay()->startOfDay();
        $conflictCheckIn = now()->addDays(2)->startOfDay();
        $conflictCheckOut = now()->addDays(4)->startOfDay();

        $booking = Booking::create([
            'booking_number' => 'BK-EXTEND02',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $originalCheckOut->format('Y-m-d'),
            'nights' => 2,
            'room_charge' => 300.00,
            'adults' => 1,
            'status' => 'checked_in',
            'checked_in_at' => $checkIn,
        ]);

        $otherGuest = Customer::create([
            'name' => 'Next Guest',
            'phone' => '0550001122',
            'type' => 'individual',
            'is_active' => true,
        ]);

        Booking::create([
            'booking_number' => 'BK-NEXT01',
            'customer_id' => $otherGuest->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => $conflictCheckIn->format('Y-m-d'),
            'check_out_date' => $conflictCheckOut->format('Y-m-d'),
            'nights' => 2,
            'room_charge' => 300.00,
            'adults' => 1,
            'status' => 'reserved',
        ]);

        // Extending to conflictCheckIn + 1 day overlaps with BK-NEXT01
        $overlapResponse = $this->actingAs($this->admin)->patch(route('bookings.extend', $booking), [
            'check_out_date' => $conflictCheckIn->copy()->addDay()->format('Y-m-d'),
        ]);

        $overlapResponse->assertSessionHasErrors(['check_out_date']);
        $booking->refresh();
        $this->assertEquals($originalCheckOut->format('Y-m-d'), $booking->check_out_date->format('Y-m-d'));
        $this->assertEquals(2, $booking->nights);
        $this->assertEquals('300.00', number_format((float) $booking->room_charge, 2, '.', ''));

        // Extending exactly up to conflictCheckIn (same-day turnover) is allowed
        $turnoverResponse = $this->actingAs($this->admin)->patch(route('bookings.extend', $booking), [
            'check_out_date' => $conflictCheckIn->format('Y-m-d'),
        ]);

        $turnoverResponse->assertRedirect(route('bookings.show', $booking));
        $turnoverResponse->assertSessionHasNoErrors();
        $booking->refresh();
        $this->assertEquals($conflictCheckIn->format('Y-m-d'), $booking->check_out_date->format('Y-m-d'));
        $this->assertEquals(3, $booking->nights);
        $this->assertEquals('450.00', number_format((float) $booking->room_charge, 2, '.', ''));
    }

    public function test_cannot_extend_checked_out_booking_or_set_date_on_or_before_checkin(): void
    {
        $checkIn = now()->subDays(2)->startOfDay();
        $checkOut = now()->startOfDay();

        $checkedInBooking = Booking::create([
            'booking_number' => 'BK-EXTEND03',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $checkOut->format('Y-m-d'),
            'nights' => 2,
            'room_charge' => 300.00,
            'adults' => 1,
            'status' => 'checked_in',
        ]);

        $this->actingAs($this->admin)
            ->patch(route('bookings.extend', $checkedInBooking), [
                'check_out_date' => $checkIn->format('Y-m-d'),
            ])
            ->assertSessionHasErrors(['check_out_date']);

        $checkedOutBooking = Booking::create([
            'booking_number' => 'BK-EXTEND04',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => $checkIn->format('Y-m-d'),
            'check_out_date' => $checkOut->format('Y-m-d'),
            'nights' => 2,
            'room_charge' => 300.00,
            'adults' => 1,
            'status' => 'checked_out',
        ]);

        $this->actingAs($this->admin)
            ->patch(route('bookings.extend', $checkedOutBooking), [
                'check_out_date' => now()->addDays(2)->format('Y-m-d'),
            ])
            ->assertSessionHas('error');
    }

    public function test_extend_stay_respects_edit_bookings_privilege(): void
    {
        $frontDeskDept = Department::where('name', 'Front Desk')->firstOrFail();

        $viewOnlyUser = User::factory()->create([
            'department_id' => $frontDeskDept->id,
            'is_active' => true,
            'has_custom_permissions' => true,
        ]);
        $viewOnlyUser->syncPermissions(['view-bookings']);

        $editorUser = User::factory()->create([
            'department_id' => $frontDeskDept->id,
            'is_active' => true,
            'has_custom_permissions' => true,
        ]);
        $editorUser->syncPermissions(['view-bookings', 'edit-bookings']);

        $booking = Booking::create([
            'booking_number' => 'BK-EXTEND05',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->admin->id,
            'check_in_date' => now()->subDay()->format('Y-m-d'),
            'check_out_date' => now()->format('Y-m-d'),
            'nights' => 1,
            'room_charge' => 150.00,
            'adults' => 1,
            'status' => 'checked_in',
        ]);

        $this->actingAs($viewOnlyUser)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee('Extend Stay');

        $this->actingAs($viewOnlyUser)
            ->patch(route('bookings.extend', $booking), [
                'check_out_date' => now()->addDays(2)->format('Y-m-d'),
            ])
            ->assertForbidden();

        $this->actingAs($editorUser)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Extend Stay');

        $this->actingAs($editorUser)
            ->patch(route('bookings.extend', $booking), [
                'check_out_date' => now()->addDays(2)->format('Y-m-d'),
            ])
            ->assertRedirect(route('bookings.show', $booking));

        $booking->refresh();
        $this->assertEquals(3, $booking->nights);
        $this->assertEquals('450.00', number_format((float) $booking->room_charge, 2, '.', ''));
    }
}
