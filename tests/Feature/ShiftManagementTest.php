<?php

namespace Tests\Feature;

use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $dept = Department::create(['name' => 'Front Desk', 'code' => 'FD']);
        $this->user = User::factory()->create([
            'department_id' => $dept->id,
            'is_active' => true,
        ]);
    }

    public function test_user_can_open_shift_with_starting_float()
    {
        $response = $this->actingAs($this->user)->post(route('shifts.store'), [
            'shift_name' => 'Morning Shift',
            'opening_float' => 250.00,
        ]);

        $response->assertRedirect(route('shifts.current'));
        $this->assertDatabaseHas('shifts', [
            'user_id' => $this->user->id,
            'shift_name' => 'Morning Shift',
            'opening_float' => 250.00,
            'status' => 'open',
        ]);
    }

    public function test_payments_auto_link_to_user_active_shift()
    {
        // Open shift
        $shift = Shift::create([
            'user_id' => $this->user->id,
            'shift_name' => 'Morning Shift',
            'opened_at' => now(),
            'opening_float' => 100.00,
            'status' => 'open',
        ]);

        $customer = Customer::create(['name' => 'John Doe', 'phone' => '1234567890']);
        $bill = Bill::create([
            'bill_number' => 'BL-12345678',
            'customer_id' => $customer->id,
            'created_by' => $this->user->id,
            'room_charge' => 500.00,
            'total_amount' => 500.00,
            'balance' => 500.00,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($this->user)->post(route('bills.payment', $bill), [
            'amount' => 200.00,
            'method' => 'cash',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'bill_id' => $bill->id,
            'shift_id' => $shift->id,
            'amount' => 200.00,
            'method' => 'cash',
        ]);

        $this->assertEquals(300.00, $shift->calculateExpectedCash());
    }

    public function test_cashier_can_close_shift_with_blind_drop_and_notes()
    {
        $shift = Shift::create([
            'user_id' => $this->user->id,
            'shift_name' => 'Evening Shift',
            'opened_at' => now()->subHours(8),
            'opening_float' => 150.00,
            'status' => 'open',
        ]);

        $customer = Customer::create(['name' => 'Jane Smith', 'phone' => '0987654321']);
        $bill = Bill::create([
            'bill_number' => 'BL-87654321',
            'customer_id' => $customer->id,
            'created_by' => $this->user->id,
            'room_charge' => 300.00,
            'total_amount' => 300.00,
            'balance' => 300.00,
            'status' => 'issued',
            'issued_at' => now(),
        ]);

        Payment::create([
            'bill_id' => $bill->id,
            'shift_id' => $shift->id,
            'received_by' => $this->user->id,
            'reference' => 'PAY-TEST1234',
            'amount' => 300.00,
            'method' => 'cash',
            'paid_at' => now(),
        ]);

        // Expected cash = 150 (float) + 300 (cash) = 450. Cashier drops 440 (10 shortage)
        $response = $this->actingAs($this->user)->post(route('shifts.close', $shift), [
            'actual_cash' => 440.00,
            'handover_notes' => 'Short 10 due to small coins shortage. All keys accounted for.',
        ]);

        $response->assertRedirect(route('shifts.show', $shift));
        $shift->refresh();

        $this->assertEquals('closed', $shift->status);
        $this->assertEquals(450.00, $shift->expected_cash);
        $this->assertEquals(440.00, $shift->actual_cash);
        $this->assertEquals(-10.00, $shift->cash_difference);
        $this->assertStringContainsString('Short 10', $shift->handover_notes);
    }
}
