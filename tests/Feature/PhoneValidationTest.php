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

    public function test_customer_phone_rejects_invalid_numbers_per_country(): void
    {
        $invalidCases = [
            ['phone_country' => 'GH', 'phone' => '9'],
            ['phone_country' => 'GH', 'phone' => '123456789'],
            ['phone_country' => 'GH', 'phone' => '050-123-456'],
            ['phone_country' => 'GH', 'phone' => '1234567890123456'],
            ['phone_country' => 'GH', 'phone' => '050abc1234'],
            ['phone_country' => 'TG', 'phone' => '1234567'], // Togo needs 8 digits
            ['phone_country' => 'NG', 'phone' => '080123456'], // Nigeria needs 10 national digits
            ['phone_country' => 'OTHER', 'phone' => '+1234567890123456'], // >15 digits
        ];

        foreach ($invalidCases as $case) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => 'Test Client',
                'phone_country' => $case['phone_country'],
                'phone' => $case['phone'],
                'type' => 'individual',
            ]);

            $response->assertSessionHasErrors(['phone']);
        }

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_customer_phone_validates_per_country_and_normalizes_to_e164(): void
    {
        $cases = [
            ['country' => 'GH', 'input' => '0504295350', 'expected' => '+233504295350'],
            ['country' => 'GH', 'input' => '241234567', 'expected' => '+233241234567'],
            ['country' => 'GH', 'input' => '+233 055 123 4567', 'expected' => '+233551234567'],
            ['country' => 'TG', 'input' => '90 12 34 56', 'expected' => '+22890123456'],
            ['country' => 'BJ', 'input' => '97123456', 'expected' => '+22997123456'],
            ['country' => 'NG', 'input' => '08012345678', 'expected' => '+2348012345678'],
            ['country' => 'GB', 'input' => '07700 900123', 'expected' => '+447700900123'],
            ['country' => 'OTHER', 'input' => '+999123456789012', 'expected' => '+999123456789012'],
        ];

        foreach ($cases as $index => $case) {
            $response = $this->actingAs($this->admin)->post(route('customers.store'), [
                'name' => 'Client ' . $index,
                'phone_country' => $case['country'],
                'phone' => $case['input'],
                'type' => 'individual',
            ]);

            $response->assertRedirect(route('customers.index'));
            $response->assertSessionHasNoErrors();

            $this->assertDatabaseHas('customers', [
                'name' => 'Client ' . $index,
                'phone' => $case['expected'],
            ]);
        }

        $customer = Customer::where('name', 'Client 0')->firstOrFail();

        // Reject invalid Ghana length on update
        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone_country' => 'GH',
            'phone' => '050123456',
            'type' => 'individual',
        ])->assertSessionHasErrors(['phone']);

        // Reject invalid emergency contact phone, accept valid & normalize
        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone_country' => 'GH',
            'phone' => '0504295350',
            'emergency_contact_phone_country' => 'GH',
            'emergency_contact_phone' => '050123456',
            'type' => 'individual',
        ])->assertSessionHasErrors(['emergency_contact_phone']);

        $this->actingAs($this->admin)->put(route('customers.update', $customer), [
            'name' => $customer->name,
            'phone_country' => 'GH',
            'phone' => '0504295350',
            'emergency_contact_phone_country' => 'GH',
            'emergency_contact_phone' => '024 987 6543',
            'type' => 'individual',
        ])->assertRedirect(route('customers.show', $customer))
            ->assertSessionHasNoErrors();

        $this->assertSame('+233249876543', $customer->fresh()->emergency_contact_phone);
    }

    public function test_duplicate_guest_detection_normalizes_and_warns(): void
    {
        // Legacy customer saved in local Ghana format with spaces
        $existing = Customer::create([
            'name' => 'Kofi Mensah',
            'phone' => '050 429 5350',
            'type' => 'individual',
            'is_active' => true,
        ]);

        // Live API check detects duplicate when entered as +233...
        $apiResponse = $this->actingAs($this->admin)->getJson(route('customers.check-phone', [
            'phone' => '+233504295350',
            'country' => 'GH',
        ]));

        $apiResponse->assertOk()
            ->assertJson([
                'valid' => true,
                'normalized' => '+233504295350',
                'exists' => true,
                'customer' => [
                    'id' => $existing->id,
                    'name' => 'Kofi Mensah',
                ],
            ]);

        // Ignoring the customer's own ID during edit reports no duplicate
        $this->actingAs($this->admin)->getJson(route('customers.check-phone', [
            'phone' => '0504295350',
            'country' => 'GH',
            'ignore_id' => $existing->id,
        ]))->assertOk()->assertJson([
            'valid' => true,
            'exists' => false,
        ]);

        // Submitting a new customer with the same normalized phone warns instead of duplicating
        $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Kofi Duplicate',
            'phone_country' => 'GH',
            'phone' => '+233504295350',
            'type' => 'individual',
        ])->assertRedirect()
            ->assertSessionHas('duplicate_customer', fn ($dup) => $dup['id'] === $existing->id && $dup['name'] === 'Kofi Mensah');

        $this->assertDatabaseCount('customers', 1);

        // Explicit confirmation allows creating a separate profile (e.g. family member sharing phone)
        $this->actingAs($this->admin)->post(route('customers.store'), [
            'name' => 'Ama Mensah',
            'phone_country' => 'GH',
            'phone' => '+233504295350',
            'type' => 'individual',
            'allow_duplicate' => '1',
        ])->assertRedirect(route('customers.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('customers', 2);
        $this->assertDatabaseHas('customers', [
            'name' => 'Ama Mensah',
            'phone' => '+233504295350',
        ]);
    }

    public function test_organization_and_walkin_phones_keep_walkin_optional_and_normalize(): void
    {
        $this->actingAs($this->admin)->post(route('organizations.store'), [
            'name' => 'Acme Corp',
            'phone_country' => 'GH',
            'phone' => '123456789',
        ])->assertSessionHasErrors(['phone']);

        $this->actingAs($this->admin)->post(route('organizations.store'), [
            'name' => 'Acme Corp',
            'phone_country' => 'GH',
            'phone' => '0241234567',
        ])->assertRedirect(route('organizations.index'))
            ->assertSessionHasNoErrors();

        $org = Organization::firstOrFail();
        $this->assertSame('+233241234567', $org->phone);

        $this->actingAs($this->admin)->put(route('organizations.update', $org), [
            'name' => 'Acme Corp',
            'phone_country' => 'TG',
            'phone' => '90123456',
            'is_active' => 1,
        ])->assertRedirect(route('organizations.show', $org))
            ->assertSessionHasNoErrors();

        $this->assertSame('+22890123456', $org->fresh()->phone);

        $foodItem = FoodItem::firstOrFail();

        // Walk-in phone is optional, validates when provided, and normalizes to E.164
        $this->actingAs($this->admin)->post(route('kitchen.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in Guest',
            'walk_in_phone_country' => 'GH',
            'walk_in_phone' => '123456789',
            'items' => [
                ['food_item_id' => $foodItem->id, 'quantity' => 1, 'unit_price' => $foodItem->price],
            ],
        ])->assertSessionHasErrors(['walk_in_phone']);

        $this->actingAs($this->admin)->post(route('kitchen.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in No Phone',
            'walk_in_phone_country' => 'GH',
            'walk_in_phone' => '',
            'items' => [
                ['food_item_id' => $foodItem->id, 'quantity' => 1, 'unit_price' => $foodItem->price],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('customers', [
            'name' => 'Walk-in No Phone',
            'phone' => 'N/A',
        ]);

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
            'walk_in_phone_country' => 'GH',
            'walk_in_phone' => '9',
            'items' => [
                ['bar_item_id' => $barItem->id, 'item_name' => $barItem->name, 'quantity' => 1, 'unit_price' => $barItem->price],
            ],
        ])->assertSessionHasErrors(['walk_in_phone']);

        $this->actingAs($this->admin)->post(route('bar.store'), [
            'customer_type' => 'walkin',
            'walk_in_name' => 'Walk-in Togo Guest',
            'walk_in_phone_country' => 'TG',
            'walk_in_phone' => '90123456',
            'items' => [
                ['bar_item_id' => $barItem->id, 'item_name' => $barItem->name, 'quantity' => 1, 'unit_price' => $barItem->price],
            ],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('customers', [
            'name' => 'Walk-in Togo Guest',
            'phone' => '+22890123456',
        ]);
    }

    public function test_phone_country_selector_renders_with_ghana_default_across_forms(): void
    {
        $customer = Customer::create([
            'name' => 'Edit Guest',
            'phone' => '+22890123456',
            'type' => 'individual',
            'is_active' => true,
        ]);
        $org = Organization::create([
            'name' => 'Edit Org',
            'phone' => '+233241234567',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->get(route('customers.create'))
            ->assertOk()
            ->assertSee('GH +233', false)
            ->assertSee('phone_country', false)
            ->assertSee(route('customers.check-phone'), false);

        // Edit page auto-detects Togo (+228) for existing guest
        $this->actingAs($this->admin)->get(route('customers.edit', $customer))
            ->assertOk()
            ->assertSee('value="TG"', false)
            ->assertSee('90123456', false);

        $this->actingAs($this->admin)->get(route('organizations.create'))
            ->assertOk()
            ->assertSee('GH +233', false);

        $this->actingAs($this->admin)->get(route('organizations.edit', $org))
            ->assertOk()
            ->assertSee('value="GH"', false)
            ->assertSee('0241234567', false);

        $this->actingAs($this->admin)->get(route('kitchen.create'))
            ->assertOk()
            ->assertSee('walk_in_phone_country', false)
            ->assertSee('GH +233', false);

        $this->actingAs($this->admin)->get(route('bar.create'))
            ->assertOk()
            ->assertSee('walk_in_phone_country', false)
            ->assertSee('GH +233', false);
    }

    public function test_kitchen_and_bar_roles_respect_view_customers_permission_on_phone_check(): void
    {
        $kitchenUser = User::factory()->create();
        $kitchenUser->assignRole('kitchen');

        $barUser = User::factory()->create();
        $barUser->assignRole('bar');

        $existing = Customer::create([
            'name' => 'Existing Guest',
            'phone' => '+233504295350',
            'type' => 'individual',
            'is_active' => true,
        ]);

        $this->actingAs($kitchenUser)->getJson(route('customers.check-phone', [
            'phone' => '0504295350',
            'country' => 'GH',
        ]))->assertOk()
            ->assertJson([
                'valid' => true,
                'exists' => true,
                'customer' => [
                    'id' => $existing->id,
                    'name' => 'Existing Guest',
                    'url' => route('customers.show', $existing),
                ],
            ]);

        $this->actingAs($barUser)->getJson(route('customers.check-phone', [
            'phone' => '0504295350',
            'country' => 'GH',
        ]))->assertOk()
            ->assertJson([
                'valid' => true,
                'exists' => true,
                'customer' => [
                    'id' => $existing->id,
                    'name' => 'Existing Guest',
                    'url' => null,
                ],
            ]);
    }
}
