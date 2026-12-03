<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permission = Permission::firstOrCreate([
            'name' => 'manage-bar-items',
            'guard_name' => 'web',
        ]);

        $frontDesk = Role::where('name', 'front_desk')->where('guard_name', 'web')->first();
        if ($frontDesk) {
            $frontDesk->givePermissionTo($permission);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        $frontDesk = Role::where('name', 'front_desk')->where('guard_name', 'web')->first();
        if ($frontDesk && $frontDesk->hasPermissionTo('manage-bar-items')) {
            $frontDesk->revokePermissionTo('manage-bar-items');
        }
    }
};
