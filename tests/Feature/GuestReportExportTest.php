<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Department;
use App\Models\Organization;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Customer $customer;
    protected Room $room;
    protected Organization $org;

    protected function setUp(): void
    {
        parent::setUp();

        $dept = Department::create(['name' => 'Management', 'code' => 'MGT']);
        $this->user = User::factory()->create([
            'department_id' => $dept->id,
            'is_active' => true,
        ]);

        $this->org = Organization::create([
            'name' => 'Acme Corporation',
            'phone' => '0241234567',
        ]);

        $this->customer = Customer::create([
            'name' => 'Robert Green',
            'phone' => '0501234567',
            'email' => 'robert@example.com',
            'type' => 'organization',
            'organization_id' => $this->org->id,
            'is_active' => true,
        ]);

        $roomType = RoomType::create([
            'name' => 'Executive Suite',
            'price_per_night' => 350.00,
            'is_active' => true,
        ]);

        $this->room = Room::create([
            'room_number' => '205',
            'room_type_id' => $roomType->id,
            'status' => 'occupied',
            'is_active' => true,
        ]);

        Booking::create([
            'booking_number' => 'BK-TESTEXPORT',
            'customer_id' => $this->customer->id,
            'room_id' => $this->room->id,
            'created_by' => $this->user->id,
            'check_in_date' => '2026-10-01',
            'check_out_date' => '2026-10-05',
            'nights' => 4,
            'room_charge' => 1400.00,
            'adults' => 1,
            'status' => 'checked_in',
        ]);
    }

    public function test_guest_report_view_renders_successfully()
    {
        $response = $this->actingAs($this->user)->get(route('reports.customers'));
        $response->assertStatus(200);
        $response->assertSee('Robert Green');
        $response->assertSee('0501234567');
        $response->assertSee('Acme Corporation');
        $response->assertSee('Room 205');
        $response->assertSee('Export to Excel');
    }

    public function test_guest_report_excel_csv_export()
    {
        $response = $this->actingAs($this->user)->get(route('reports.customers.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();
        $this->assertStringContainsString('Guest Name', $content);
        $this->assertStringContainsString('Contact Phone', $content);
        $this->assertStringContainsString('Organization', $content);
        $this->assertStringContainsString('Check-In Date', $content);
        $this->assertStringContainsString('Check-Out Date', $content);
        $this->assertStringContainsString('Robert Green', $content);
        $this->assertStringContainsString('0501234567', $content);
        $this->assertStringContainsString('Acme Corporation', $content);
        $this->assertStringContainsString('2026-10-01', $content);
        $this->assertStringContainsString('2026-10-05', $content);
    }
}
