<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingOverlapTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected RoomType $roomType;
    protected Room $room;
    protected Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $dept = Department::create(['name' => 'Front Desk', 'code' => 'FD']);
        $this->user = User::factory()->create([
            'department_id' => $dept->id,
            'is_active' => true,
        ]);

        $this->roomType = RoomType::create([
            'name' => 'Deluxe Suite',
            'price_per_night' => 250.00,
            'is_active' => true,
        ]);

        $this->room = Room::create([
            'room_number' => '101',
            'room_type_id' => $this->roomType->id,
            'status' => 'available',
            'is_active' => true,
        ]);

        $this->customer = Customer::create([
            'name' => 'Alice Wonder',
            'phone' => '1122334455',
            'is_active' => true,
        ]);
    }

    public function test_cannot_create_booking_overlapping_existing_reservation()
    {
        // Existing booking from 2026-10-10 to 2026-10-15
        Booking::create([
            'booking_number' => 'BK-EXISTING',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->user->id,
            'check_in_date' => '2026-10-10',
            'check_out_date' => '2026-10-15',
            'nights' => 5,
            'room_charge' => 1250.00,
            'adults' => 2,
            'status' => 'reserved',
        ]);

        // Attempt overlapping booking (2026-10-12 to 2026-10-18)
        $response = $this->actingAs($this->user)->post(route('bookings.store'), [
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'check_in_date' => '2026-10-12',
            'check_out_date' => '2026-10-18',
            'adults' => 1,
        ]);

        $response->assertSessionHasErrors(['room_id']);
        $this->assertEquals(1, Booking::where('room_id', $this->room->id)->count());
    }

    public function test_can_create_booking_on_non_overlapping_dates()
    {
        // Existing booking from 2026-10-10 to 2026-10-15
        Booking::create([
            'booking_number' => 'BK-EXISTING',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->user->id,
            'check_in_date' => '2026-10-10',
            'check_out_date' => '2026-10-15',
            'nights' => 5,
            'room_charge' => 1250.00,
            'adults' => 2,
            'status' => 'reserved',
        ]);

        // Non-overlapping booking starting right after checkout (2026-10-15 to 2026-10-20)
        $response = $this->actingAs($this->user)->post(route('bookings.store'), [
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'check_in_date' => '2026-10-15',
            'check_out_date' => '2026-10-20',
            'adults' => 1,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertEquals(2, Booking::where('room_id', $this->room->id)->count());
    }
}
