<?php

namespace App\Services;

use App\Models\LaundryItem;
use Database\Seeders\LaundryItemSeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class HousekeepingLinenSetup
{
    private static bool $checked = false;

    /**
     * Ensure inventory_transactions tracking columns, laundry permissions,
     * and default hotel linen items exist even if migrations/seeders have not
     * been executed manually on the current deployment environment.
     */
    public static function ensureReady(): void
    {
        if (self::$checked) {
            return;
        }
        self::$checked = true;

        try {
            if (!Schema::hasTable('inventory_transactions') || !Schema::hasTable('laundry_items')) {
                return;
            }

            $needsColumns = !Schema::hasColumn('inventory_transactions', 'issue_date')
                || !Schema::hasColumn('inventory_transactions', 'room_id')
                || !Schema::hasColumn('inventory_transactions', 'return_condition');

            if ($needsColumns) {
                self::ensureTransactionColumns();
                self::ensureLaundryPermissions();
                (new LaundryItemSeeder())->run();
                return;
            }

            if (LaundryItem::count() === 0) {
                (new LaundryItemSeeder())->run();
            }
        } catch (\Throwable $e) {
            // Do not crash page loads if the DB user lacks DDL permissions;
            // controllers check Schema::hasColumn() and fall back gracefully.
            report($e);
        }
    }

    public static function ensureTransactionColumns(): void
    {
        Schema::table('inventory_transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('inventory_transactions', 'issue_date')) {
                $table->date('issue_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('inventory_transactions', 'room_id')) {
                $table->foreignId('room_id')->nullable()->after('issue_date')->constrained('rooms')->nullOnDelete();
            }
            if (!Schema::hasColumn('inventory_transactions', 'return_condition')) {
                $table->string('return_condition')->nullable()->after('room_id');
            }
        });
    }

    public static function ensureLaundryPermissions(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $processLaundry = Permission::firstOrCreate([
            'name' => 'process-laundry',
            'guard_name' => 'web',
        ]);
        $manageLaundryItems = Permission::firstOrCreate([
            'name' => 'manage-laundry-items',
            'guard_name' => 'web',
        ]);
        $viewLaundryItems = Permission::firstOrCreate([
            'name' => 'view-laundry-items',
            'guard_name' => 'web',
        ]);

        foreach (['admin', 'laundry'] as $roleName) {
            $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
            if ($role) {
                $role->givePermissionTo([$processLaundry, $manageLaundryItems, $viewLaundryItems]);
            }
        }

        $management = Role::where('name', 'management')->where('guard_name', 'web')->first();
        if ($management) {
            $management->givePermissionTo([$viewLaundryItems]);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public static function hasColumn(string $column): bool
    {
        try {
            return Schema::hasColumn('inventory_transactions', $column);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function resetCacheForTesting(): void
    {
        self::$checked = false;
    }
}
