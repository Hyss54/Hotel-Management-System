<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\InventoryTransaction;
use App\Models\LaundryItem;
use App\Models\Room;
use App\Models\User;
use App\Services\HousekeepingLinenSetup;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HousekeepingLinenManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $housekeepingUser;
    private User $laundryUser;
    private Room $room;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $hkDept = Department::where('name', 'Housekeeping')->firstOrFail();
        $laundryDept = Department::where('name', 'Laundry')->firstOrFail();

        $this->housekeepingUser = User::factory()->create(['department_id' => $hkDept->id]);
        $this->housekeepingUser->assignRole('housekeeping');

        $this->laundryUser = User::factory()->create(['department_id' => $laundryDept->id]);
        $this->laundryUser->assignRole('laundry');

        $this->room = Room::firstOrFail();
    }

    public function test_housekeeping_page_displays_activated_linen_items_and_pickup_fields(): void
    {
        $response = $this->actingAs($this->housekeepingUser)->get(route('housekeeping.index'));

        $response->assertOk();
        $response->assertSee('Linen &amp; Laundry Management', false);
        $response->assertSee('Bed Sheet');
        $response->assertSee('Pillow');
        $response->assertSee('Bedspread');
        $response->assertSee('Duvet');
        $response->assertSee('Pick Qty for Day');
        $response->assertSee('Pick Selected Items &amp; Deduct Stock', false);
    }

    public function test_housekeeping_daily_pickup_deducts_from_stock_and_tracks_in_use(): void
    {
        $bedSheet = LaundryItem::where('name', 'Bed Sheet')->firstOrFail();
        $pillow = LaundryItem::where('name', 'Pillow')->firstOrFail();
        $bedspread = LaundryItem::where('name', 'Bedspread')->firstOrFail();
        $duvet = LaundryItem::where('name', 'Duvet')->firstOrFail();

        $initialSheetStock = $bedSheet->stock_quantity;
        $initialPillowStock = $pillow->stock_quantity;
        $initialBedspreadStock = $bedspread->stock_quantity;
        $initialDuvetStock = $duvet->stock_quantity;

        $today = today()->format('Y-m-d');

        $response = $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.issue-daily'), [
            'issue_date' => $today,
            'room_id' => $this->room->id,
            'notes' => 'Morning cleaning shift',
            'quantities' => [
                $bedSheet->id => 4,
                $pillow->id => 6,
                $bedspread->id => 2,
                $duvet->id => 2,
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $bedSheet->refresh();
        $pillow->refresh();
        $bedspread->refresh();
        $duvet->refresh();

        $this->assertEquals($initialSheetStock - 4, $bedSheet->stock_quantity);
        $this->assertEquals(4, $bedSheet->in_housekeeping_quantity);

        $this->assertEquals($initialPillowStock - 6, $pillow->stock_quantity);
        $this->assertEquals(6, $pillow->in_housekeeping_quantity);

        $this->assertEquals($initialBedspreadStock - 2, $bedspread->stock_quantity);
        $this->assertEquals(2, $bedspread->in_housekeeping_quantity);

        $this->assertEquals($initialDuvetStock - 2, $duvet->stock_quantity);
        $this->assertEquals(2, $duvet->in_housekeeping_quantity);

        $this->assertDatabaseHas('inventory_transactions', [
            'laundry_item_id' => $bedSheet->id,
            'transaction_type' => 'daily_issue',
            'quantity' => 4,
            'status' => 'completed',
            'room_id' => $this->room->id,
            'created_by' => $this->housekeepingUser->id,
        ]);
    }

    public function test_daily_pickup_rejects_quantities_exceeding_available_stock_atomically(): void
    {
        $bedSheet = LaundryItem::where('name', 'Bed Sheet')->firstOrFail();
        $pillow = LaundryItem::where('name', 'Pillow')->firstOrFail();

        $initialSheetStock = $bedSheet->stock_quantity;
        $initialPillowStock = $pillow->stock_quantity;

        $response = $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.issue-daily'), [
            'issue_date' => today()->format('Y-m-d'),
            'quantities' => [
                $bedSheet->id => 2,
                $pillow->id => $initialPillowStock + 10,
            ],
        ]);

        $response->assertSessionHasErrors(["quantities.{$pillow->id}"]);

        // Ensure Bed Sheet was NOT partially deducted either
        $this->assertEquals($initialSheetStock, $bedSheet->fresh()->stock_quantity);
        $this->assertEquals(0, $bedSheet->fresh()->in_housekeeping_quantity);
    }

    public function test_daily_pickup_requires_at_least_one_positive_quantity(): void
    {
        $bedSheet = LaundryItem::where('name', 'Bed Sheet')->firstOrFail();

        $response = $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.issue-daily'), [
            'issue_date' => today()->format('Y-m-d'),
            'quantities' => [
                $bedSheet->id => 0,
            ],
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_full_laundering_cycle_from_pickup_to_dirty_return_to_washed_clean_stock(): void
    {
        $duvet = LaundryItem::where('name', 'Duvet')->firstOrFail();
        $startingStock = $duvet->stock_quantity;

        // 1. Housekeeping picks 3 duvets for daily cleaning
        $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.issue-daily'), [
            'issue_date' => today()->format('Y-m-d'),
            'quantities' => [$duvet->id => 3],
        ])->assertRedirect();

        $duvet->refresh();
        $this->assertEquals($startingStock - 3, $duvet->stock_quantity);
        $this->assertEquals(3, $duvet->in_housekeeping_quantity);

        // 2. Housekeeping returns 2 dirty duvets for laundering
        $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.collect-dirty'), [
            'laundry_item_id' => $duvet->id,
            'quantity' => 2,
            'return_condition' => 'dirty',
            'room_id' => $this->room->id,
            'notes' => 'Guest checked out',
        ])->assertRedirect();

        $txn = InventoryTransaction::where('laundry_item_id', $duvet->id)
            ->where('transaction_type', 'dirty_collection')
            ->latest('id')
            ->firstOrFail();

        // 3. Laundry approves receipt of dirty duvets -> moves to dirty_quantity
        $this->actingAs($this->laundryUser)->post(route('inventory-sync.approve-request', $txn))
            ->assertRedirect();

        $duvet->refresh();
        $this->assertEquals(1, $duvet->in_housekeeping_quantity);
        $this->assertEquals(2, $duvet->dirty_quantity);
        $this->assertEquals($startingStock - 3, $duvet->stock_quantity);

        // 4. Laundry marks 2 duvets as clean after laundering -> returns to available clean stock
        $this->actingAs($this->laundryUser)->get(route('laundry-items.index'))
            ->assertOk()
            ->assertSee('Mark as Clean');

        $this->actingAs($this->laundryUser)->post(route('inventory-sync.mark-clean'), [
            'laundry_item_id' => $duvet->id,
            'quantity' => 2,
        ])->assertRedirect();

        $duvet->refresh();
        $this->assertEquals(0, $duvet->dirty_quantity);
        $this->assertEquals($startingStock - 1, $duvet->stock_quantity);
    }

    public function test_housekeeping_page_auto_recovers_if_new_columns_and_items_are_missing(): void
    {
        // Simulate a live database that has not yet run the new migration
        Schema::table('inventory_transactions', function (Blueprint $table) {
            $table->dropForeign(['room_id']);
            $table->dropColumn(['issue_date', 'room_id', 'return_condition']);
        });
        LaundryItem::query()->delete();
        HousekeepingLinenSetup::resetCacheForTesting();

        $response = $this->actingAs($this->housekeepingUser)->get(route('housekeeping.index'));

        $response->assertOk();
        $response->assertSee('Bed Sheet');
        $response->assertSee('Pillow');
        $response->assertSee('Bedspread');
        $response->assertSee('Duvet');
        $this->assertTrue(Schema::hasColumn('inventory_transactions', 'issue_date'));
        $this->assertTrue(Schema::hasColumn('inventory_transactions', 'room_id'));
        $this->assertTrue(Schema::hasColumn('inventory_transactions', 'return_condition'));
    }

    public function test_admin_can_add_stock_to_existing_item_immediately(): void
    {
        $admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
        $bedSheet = LaundryItem::where('name', 'Bed Sheet')->firstOrFail();
        $initialStock = $bedSheet->stock_quantity;

        $response = $this->actingAs($admin)->post(route('inventory-sync.restock'), [
            'laundry_item_id' => $bedSheet->id,
            'quantity' => 25,
            'notes' => 'New vendor delivery',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals($initialStock + 25, $bedSheet->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_transactions', [
            'laundry_item_id' => $bedSheet->id,
            'transaction_type' => 'restock',
            'quantity' => 25,
            'status' => 'completed',
            'created_by' => $admin->id,
        ]);
    }

    public function test_user_stock_addition_requires_admin_approval_before_taking_effect(): void
    {
        $admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
        $pillow = LaundryItem::where('name', 'Pillow')->firstOrFail();
        $initialStock = $pillow->stock_quantity;

        // 1. Housekeeping user submits a stock addition
        $response = $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.restock'), [
            'laundry_item_id' => $pillow->id,
            'quantity' => 15,
            'notes' => 'Purchased extra pillows',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('info');

        // Stock must NOT change yet
        $this->assertEquals($initialStock, $pillow->fresh()->stock_quantity);

        $restockTxn = InventoryTransaction::where('laundry_item_id', $pillow->id)
            ->where('transaction_type', 'restock')
            ->where('status', 'pending')
            ->latest('id')
            ->firstOrFail();

        // 2. Non-admin cannot approve or deny the stock addition
        $this->actingAs($this->laundryUser)
            ->post(route('inventory-sync.approve-request', $restockTxn))
            ->assertStatus(403);
        $this->actingAs($this->housekeepingUser)
            ->post(route('inventory-sync.deny-request', $restockTxn))
            ->assertStatus(403);
        $this->assertEquals($initialStock, $pillow->fresh()->stock_quantity);

        // 3. Admin sees it in Approvals and approves it
        $this->actingAs($admin)
            ->get(route('approvals.index'))
            ->assertOk()
            ->assertSee('Linen &amp; Housekeeping Stock Additions', false)
            ->assertSee('Pillow')
            ->assertSee('+15 pcs');

        $this->actingAs($admin)
            ->post(route('inventory-sync.approve-request', $restockTxn))
            ->assertRedirect();

        $this->assertEquals($initialStock + 15, $pillow->fresh()->stock_quantity);
        $this->assertEquals('approved', $restockTxn->fresh()->status);
    }

    public function test_admin_can_reject_user_stock_addition_without_changing_stock(): void
    {
        $admin = User::where('email', 'admin@goldplushotel.com')->firstOrFail();
        $duvet = LaundryItem::where('name', 'Duvet')->firstOrFail();
        $initialStock = $duvet->stock_quantity;

        $this->actingAs($this->housekeepingUser)->post(route('inventory-sync.restock'), [
            'laundry_item_id' => $duvet->id,
            'quantity' => 10,
            'notes' => 'Duplicate entry',
        ])->assertRedirect();

        $restockTxn = InventoryTransaction::where('laundry_item_id', $duvet->id)
            ->where('transaction_type', 'restock')
            ->where('status', 'pending')
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($admin)->post(route('inventory-sync.deny-request', $restockTxn), [
            'reason' => 'Duplicate count',
        ])->assertRedirect();

        $this->assertEquals($initialStock, $duvet->fresh()->stock_quantity);
        $this->assertEquals('denied', $restockTxn->fresh()->status);
    }
}
