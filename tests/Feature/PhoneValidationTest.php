<?php

namespace Tests\Feature;

use App\Models\BarItem;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Models\Organization;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhoneValidationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
    }

    public function test_customer_phone_rejects_fewer_than_10_or_more_than_15_digits(): void
    {
        $invalidPhones = [
            '9',
            '123456789',
            '050-123-456',
            '1234567890123456',
            '+1234567890123456',
            '050abc1234',
        ];

        foreach ($invalidPhones as $badPhone) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => 'Test Client',
                'phone' => $badPhone,
                'type' => 'individual',
            ]);

            $response->assertSessionHasErrors(['phone']);
        }

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_phone_accepts_10_to_15_digits_on_create_and_update(): void
    {
        $validPhones = [
            '0504295350',
            '+233504295350',
            '+233 50 429 5350',
            '123456789012345',
            '+123456789012345',
        ];

        foreach ($validPhones as $index => $goodPhone) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => 'Client ' . $index,
                'phone' => $goodPhone,
                'type' => 'individual',
            ]);

            $response->assertRedirect(route('customers.index'));
            $response->assertSessionHasNoErrors();
        }

        $customer = Customer::firstOrFail();

        // Reject 9 digits on update
        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone' => '123456789',
            'type' => 'individual',
        ])->assertSessionHasErrors(['phone']);

        // Reject invalid emergency contact phone, accept blank or 10-15 digits
        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone' => '0504295350',
            'emergency_contact_phone' => '050123456',
            'type' => 'individual',
        ])->assertSessionHasErrors(['emergency_contact_phone']);

        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone' => '0504295350',
            'emergency_contact_phone' => '+233241234567',
            'type' => 'individual',
        ])->assertRedirect(route('customers.show', $customer))
            ->assertSessionHasNoErrors();
    }

    public function test_organization_and_walkin_phones_enforce_10_to_15_digits(): void
    {
        $this->actingAs($this->admin)->post(route('organizations.store'), [
            'name' => 'Acme Corp',
            'phone' => '123456789',
        ])->assertSessionHasErrors(['phone']);

        $this->actingAs($this->admin)->post(route('organizations.store'), [
            'name' => 'Acme Corp',
            'phone' => '0241234567',
        ])->assertRedirect(route('organizations.index'))
            ->assertSessionHasNoErrors();

        $org = Organization::firstOrFail();

        $this->actingAs($this->admin)->put(route('organizations.update', $org), [
            'name' => 'Acme Corp',
            'phone' => '1234567890123456',
            'is_active' => 1,
        ])->assertSessionHasErrors(['phone']);

        $foodItem = FoodItem::firstOrFail();

        // Walk-in phone is optional, but if provided must be 10-15 digits
        $this->actingAs($this->admin)->post(route('kitchen.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in Guest',
            'walk_in_phone' => '123456789',
            'items' => [
                ['food_item_id' => $foodItem->id, 'quantity' => 1, 'unit_price' => $foodItem->price],
            ],
        ])->assertSessionHasErrors(['walk_in_phone']);

        $this->actingAs($this->admin)->post(route('kitchen.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in Guest',
            'walk_in_phone' => '',
            'items' => [
                ['food_item_id' => $foodItem->id, 'quantity' => 1, 'unit_price' => $foodItem->price],
            ],
        ])->assertSessionHasNoErrors();

        $barItem = BarItem::create([
            'name' => 'Test Drink',
            'category' => 'Soft Drink',
            'price' => 10.00,
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->post(route('bar.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in Bar Guest',
            'walk_in_phone' => '9',
            'items' => [
                ['bar_item_id' => $barItem->id, 'item_name' => $barItem->name, 'quantity' => 1, 'unit_price' => $barItem->price],
            ],
        ])->assertSessionHasErrors(['walk_in_phone']);
    }
}
