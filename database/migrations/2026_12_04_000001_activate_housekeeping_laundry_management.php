<?php

use Database\Seeders\LaundryItemSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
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

        // Populate default linen & guest room items if missing
        (new LaundryItemSeeder())->run();
    }

    public function down(): void
    {
        Schema::table('inventory_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('inventory_transactions', 'room_id')) {
                $table->dropForeign(['room_id']);
                $table->dropColumn('room_id');
            }
            if (Schema::hasColumn('inventory_transactions', 'issue_date')) {
                $table->dropColumn('issue_date');
            }
            if (Schema::hasColumn('inventory_transactions', 'return_condition')) {
                $table->dropColumn('return_condition');
            }
        });
    }
};
