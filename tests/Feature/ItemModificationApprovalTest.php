<?php

namespace Tests\Feature;

use App\Models\BarItem;
use App\Models\FoodItem;
use App\Models\ItemModificationRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemModificationApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function getKitchenUser(): User
    {
        $user = User::factory()->create(['email' => 'kitchen_test_' . uniqid() . '@test.com']);
        $user->givePermissionTo(['view-food-menu', 'manage-food-menu']);
        return $user;
    }

    private function getBarUser(): User
    {
        $user = User::factory()->create(['email' => 'bar_test_' . uniqid() . '@test.com']);
        $user->givePermissionTo(['view-bar-items', 'manage-bar-items']);
        return $user;
    }

    private function getAdminUser(): User
    {
        return User::where('email', 'admin@goldplushotel.com')->first();
    }

    public function test_non_admin_food_item_creation_requires_admin_approval(): void
    {
        $kitchenUser = $this->getKitchenUser();

        $response = $this->actingAs($kitchenUser)->post(route('food-menu.store'), [
            'name' => 'Grilled Chicken Salad',
            'category' => 'Main Course',
            'price' => 35.00,
            'description' => 'Fresh vegetables with grilled chicken breasts.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('food-menu.index'));
        $response->assertSessionHas('info');

        // Verify food item is NOT created yet
        $this->assertDatabaseMissing('food_items', ['name' => 'Grilled Chicken Salad']);

        // Verify modification request IS created in pending status
        $this->assertDatabaseHas('item_modification_requests', [
            'item_type' => 'food',
            'action' => 'create',
            'status' => 'pending',
            'requested_by' => $kitchenUser->id,
        ]);
    }

    public function test_admin_can_approve_food_item_creation_request(): void
    {
        $kitchenUser = $this->getKitchenUser();
        $adminUser = $this->getAdminUser();

        $requestModel = ItemModificationRequest::create([
            'item_type' => 'food',
            'action' => 'create',
            'payload' => [
                'name' => 'Spicy Goat Soup',
                'category' => 'Soups & Stews',
                'price' => 45.00,
                'description' => 'Hot African goat soup.',
                'is_active' => true,
            ],
            'requested_by' => $kitchenUser->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($adminUser)->post(route('approvals.approve', $requestModel));
        $response->assertRedirect();

        // Verify food item is now created in DB
        $this->assertDatabaseHas('food_items', ['name' => 'Spicy Goat Soup', 'price' => 45.00]);

        // Verify request status updated to approved
        $this->assertDatabaseHas('item_modification_requests', [
            'id' => $requestModel->id,
            'status' => 'approved',
            'reviewed_by' => $adminUser->id,
        ]);
    }

    public function test_non_admin_bar_item_update_requires_admin_approval(): void
    {
        $barUser = $this->getBarUser();
        $barItem = BarItem::create([
            'name' => 'Club Beer 620ml',
            'price' => 20.00,
            'stock_quantity' => 100,
            'is_active' => true,
        ]);

        $response = $this->actingAs($barUser)->put(route('bar-items.update', $barItem), [
            'name' => 'Club Beer 620ml',
            'price' => 25.00, // Proposed price increase
            'stock_quantity' => 120,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('bar-items.index'));
        $response->assertSessionHas('info');

        // Price should still be 20.00 in database
        $this->assertEquals(20.00, $barItem->fresh()->price);

        // Pending modification request should exist
        $this->assertDatabaseHas('item_modification_requests', [
            'item_type' => 'bar',
            'item_id' => $barItem->id,
            'action' => 'update',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_reject_modification_request(): void
    {
        $barUser = $this->getBarUser();
        $adminUser = $this->getAdminUser();

        $requestModel = ItemModificationRequest::create([
            'item_type' => 'bar',
            'action' => 'create',
            'payload' => [
                'name' => 'Unapproved Drink',
                'price' => 100.00,
                'stock_quantity' => 10,
                'is_active' => true,
            ],
            'requested_by' => $barUser->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($adminUser)->post(route('approvals.reject', $requestModel), [
            'rejection_reason' => 'Price is too high',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('bar_items', ['name' => 'Unapproved Drink']);
        $this->assertDatabaseHas('item_modification_requests', [
            'id' => $requestModel->id,
            'status' => 'rejected',
            'rejection_reason' => 'Price is too high',
        ]);
    }

    public function test_admin_can_modify_food_item_directly_without_queue(): void
    {
        $adminUser = $this->getAdminUser();

        $response = $this->actingAs($adminUser)->post(route('food-menu.store'), [
            'name' => 'Direct Admin Dish',
            'category' => 'Main Course',
            'price' => 60.00,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('food-menu.index'));
        $response->assertSessionHas('success');

        // Should exist immediately in food_items
        $this->assertDatabaseHas('food_items', ['name' => 'Direct Admin Dish']);
    }

    public function test_front_desk_can_submit_bar_inventory_item_for_admin_approval(): void
    {
        $frontDesk = User::factory()->create(['email' => 'fd_bar_test_' . uniqid() . '@test.com']);
        $frontDesk->assignRole('front_desk');

        $this->actingAs($frontDesk)
            ->get(route('bar-items.index'))
            ->assertOk()
            ->assertSee('Add New Item');

        $this->actingAs($frontDesk)
            ->get(route('bar-items.create'))
            ->assertOk()
            ->assertSee('Submit for Admin Approval');

        $response = $this->actingAs($frontDesk)->post(route('bar-items.store'), [
            'name' => 'Malta Guinness Can',
            'price' => 15.00,
            'stock_quantity' => 48,
            'description' => 'Non-alcoholic malt drink',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('bar-items.index'));
        $response->assertSessionHas('info');

        // Item should NOT be live yet until Admin approves
        $this->assertDatabaseMissing('bar_items', ['name' => 'Malta Guinness Can']);

        $requestModel = ItemModificationRequest::where('item_type', 'bar')
            ->where('action', 'create')
            ->where('requested_by', $frontDesk->id)
            ->firstOrFail();

        $this->assertEquals('pending', $requestModel->status);

        // Admin approves the request
        $adminUser = $this->getAdminUser();
        $this->actingAs($adminUser)
            ->post(route('approvals.approve', $requestModel))
            ->assertRedirect();

        $this->assertDatabaseHas('bar_items', [
            'name' => 'Malta Guinness Can',
            'stock_quantity' => 48,
        ]);
    }
}
