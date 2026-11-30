<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $user = \App\Models\User::factory()->create();
        $user->givePermissionTo(
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => 'view-dashboard', 'guard_name' => 'web'])
        );
        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
    }
}
