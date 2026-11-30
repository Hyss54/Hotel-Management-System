<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Incident;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->user->givePermissionTo([
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'view-incidents', 'guard_name' => 'web']),
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'manage-incidents', 'guard_name' => 'web']),
        ]);
    }

    public function test_user_can_view_incidents_index()
    {
        $response = $this->actingAs($this->user)->get(route('incidents.index'));
        $response->assertStatus(200);
    }

    public function test_user_can_create_incident()
    {
        $customer = Customer::factory()->create(['is_active' => true]);
        $room = Room::factory()->create(['is_active' => true]);

        $data = [
            'customer_id' => $customer->id,
            'room_id' => $room->id,
            'title' => 'Test Incident',
            'description' => 'Test Description',
            'severity' => 'high',
        ];

        $response = $this->actingAs($this->user)->post(route('incidents.store'), $data);

        $response->assertRedirect(route('incidents.index'));
        $this->assertDatabaseHas('incidents', [
            'title' => 'Test Incident',
            'severity' => 'high',
        ]);
    }

    public function test_user_can_update_incident_status()
    {
        $incident = Incident::factory()->create(['status' => 'open']);

        $response = $this->actingAs($this->user)->patch(route('incidents.updateStatus', $incident), [
            'status' => 'resolved',
        ]);

        $response->assertRedirect();
        $this->assertEquals('resolved', $incident->fresh()->status);
    }

    public function test_user_can_create_incident_without_customer()
    {
        $room = Room::factory()->create(['is_active' => true]);

        $data = [
            'customer_id' => null,
            'room_id' => $room->id,
            'title' => 'General Maintenance Incident',
            'description' => 'Hallway light fixture flickering',
            'severity' => 'low',
        ];

        $response = $this->actingAs($this->user)->post(route('incidents.store'), $data);

        $response->assertRedirect(route('incidents.index'));
        $this->assertDatabaseHas('incidents', [
            'title' => 'General Maintenance Incident',
            'customer_id' => null,
            'severity' => 'low',
        ]);
    }

    public function test_user_can_view_incident_without_customer()
    {
        $incident = Incident::factory()->create([
            'customer_id' => null,
            'title' => 'General Issue',
            'description' => 'AC in lobby not cooling',
        ]);

        $indexResponse = $this->actingAs($this->user)->get(route('incidents.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('General / No Guest');

        $showResponse = $this->actingAs($this->user)->get(route('incidents.show', $incident));
        $showResponse->assertStatus(200);
        $showResponse->assertSee('No specific guest attached to this incident report');
    }

    public function test_user_can_edit_incident()
    {
        $incident = Incident::factory()->create();

        $response = $this->actingAs($this->user)->get(route('incidents.edit', $incident));
        $response->assertStatus(200);

        $response = $this->actingAs($this->user)->put(route('incidents.update', $incident), [
            'customer_id' => $incident->customer_id,
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'severity' => 'low',
        ]);

        $response->assertRedirect(route('incidents.show', $incident));
        $this->assertEquals('Updated Title', $incident->fresh()->title);
    }
}
