<?php

namespace Database\Seeders;

use App\Models\LaundryItem;
use Illuminate\Database\Seeder;

class LaundryItemSeeder extends Seeder
{
    /**
     * Seed standard hotel linen and guest room items used by housekeeping and laundry.
     */
    public function run(): void
    {
        $items = [
            [
                'name' => 'Bed Sheet',
                'description' => 'Freshly laundered flat and fitted bed sheets for guest rooms.',
                'stock_quantity' => 60,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Pillow',
                'description' => 'Standard and plush guest sleeping pillows.',
                'stock_quantity' => 60,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Pillowcase',
                'description' => 'Clean laundered pillow covers for guest beds.',
                'stock_quantity' => 80,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Bedspread',
                'description' => 'Decorative guest bed covers and bedspreads.',
                'stock_quantity' => 35,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Duvet',
                'description' => 'Guest room duvets and comforters.',
                'stock_quantity' => 35,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Duvet Cover',
                'description' => 'Laundered protective duvet covers for guest beds.',
                'stock_quantity' => 45,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Bath Towel',
                'description' => 'Large cotton guest bath towels.',
                'stock_quantity' => 60,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Hand Towel',
                'description' => 'Guest bathroom hand towels.',
                'stock_quantity' => 60,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Face Towel',
                'description' => 'Soft guest washcloths and face towels.',
                'stock_quantity' => 60,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Bath Mat',
                'description' => 'Absorbent non-slip bathroom floor mats.',
                'stock_quantity' => 35,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 10,
                'is_active' => true,
            ],
            [
                'name' => 'Blanket',
                'description' => 'Extra warm guest room blankets.',
                'stock_quantity' => 30,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Mattress Protector',
                'description' => 'Quilted waterproof mattress protectors.',
                'stock_quantity' => 30,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Bathrobe',
                'description' => 'Freshly laundered guest bathrobes.',
                'stock_quantity' => 25,
                'dirty_quantity' => 0,
                'in_housekeeping_quantity' => 0,
                'unit' => 'pcs',
                'min_stock_level' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            LaundryItem::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
