<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Customer;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_endpoint()
    {
        $this->seed(); // Seed the database to get an admin user and realistic data
        $admin = User::first();
        $this->actingAs($admin);
        
        $customer = Customer::firstOrCreate(['email' => 'john@example.com'], ['name' => 'John Doe', 'phone' => '123456789']);
        $room = Room::first();
        $booking = Booking::create([
            'booking_number' => 'BK-001',
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addDays(2)->toDateString(),
            'status' => 'checked_in',
            'room_charge' => 100,
            'adults' => 1,
            'children' => 0,
        ]);
        
        $this->withoutExceptionHandling();
        $response = $this->post(route('bookings.check-out', $booking));
        $response->assertStatus(302);
        
        $booking->refresh();
        $this->assertEquals('checked_out', $booking->status);
    }
}
