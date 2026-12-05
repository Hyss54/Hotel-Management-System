<?php

namespace App\Services;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PrivilegeCatalog
{
    /**
     * Grouped system privileges displayed on User Create/Edit forms.
     *
     * @return array<string, array{label: string, description: string, permissions: array<string, array{label: string, action: string}>}>
     */
    public static function groups(): array
    {
        return [
            'bookings' => [
                'label' => 'Bookings & Front Desk',
                'description' => 'Reservations, guest check-in/out, and booking modifications',
                'permissions' => [
                    'view-bookings' => ['label' => 'View Bookings & Front Desk Portal', 'action' => 'view'],
                    'manage-bookings' => ['label' => 'Create Bookings & Check-In / Check-Out', 'action' => 'create'],
                    'edit-bookings' => ['label' => 'Edit Bookings', 'action' => 'edit'],
                    'delete-bookings' => ['label' => 'Delete / Cancel Bookings', 'action' => 'delete'],
                ],
            ],
            'customers' => [
                'label' => 'Guests & Organizations',
                'description' => 'Guest profiles, corporate accounts, and receipts',
                'permissions' => [
                    'view-customers' => ['label' => 'View Guests & Organizations', 'action' => 'view'],
                    'manage-customers' => ['label' => 'Create Guests & Organizations', 'action' => 'create'],
                    'edit-customers' => ['label' => 'Edit Guests & Organizations', 'action' => 'edit'],
                    'delete-customers' => ['label' => 'Delete Guests & Organizations', 'action' => 'delete'],
                ],
            ],
            'rooms' => [
                'label' => 'Rooms & Room Types',
                'description' => 'Room inventory, room types, pricing, and room availability status',
                'permissions' => [
                    'view-rooms' => ['label' => 'View Rooms', 'action' => 'view'],
                    'manage-rooms' => ['label' => 'Create Rooms & Room Types', 'action' => 'create'],
                    'edit-rooms' => ['label' => 'Edit Rooms & Room Types', 'action' => 'edit'],
                    'delete-rooms' => ['label' => 'Delete Rooms & Room Types', 'action' => 'delete'],
                    'update-room-status' => ['label' => 'Update Room Status', 'action' => 'manage'],
                ],
            ],
            'kitchen' => [
                'label' => 'Kitchen & Food Menu',
                'description' => 'Kitchen orders and restaurant menu items',
                'permissions' => [
                    'view-kitchen-orders' => ['label' => 'View Kitchen Orders', 'action' => 'view'],
                    'manage-kitchen-orders' => ['label' => 'Create & Update Kitchen Orders', 'action' => 'create'],
                    'view-food-menu' => ['label' => 'View Food Menu', 'action' => 'view'],
                    'manage-food-menu' => ['label' => 'Create Food Menu Items', 'action' => 'create'],
                    'edit-food-menu' => ['label' => 'Edit Food Menu Items', 'action' => 'edit'],
                    'delete-food-menu' => ['label' => 'Delete Food Menu Items', 'action' => 'delete'],
                ],
            ],
            'bar' => [
                'label' => 'Bar & Bar Inventory',
                'description' => 'Bar orders, drink stock, and bar item management',
                'permissions' => [
                    'view-bar-orders' => ['label' => 'View Bar Orders', 'action' => 'view'],
                    'manage-bar-orders' => ['label' => 'Create & Update Bar Orders', 'action' => 'create'],
                    'view-bar-items' => ['label' => 'View Bar Inventory', 'action' => 'view'],
                    'manage-bar-items' => ['label' => 'Create Bar Inventory Items', 'action' => 'create'],
                    'edit-bar-items' => ['label' => 'Edit Bar Inventory Items', 'action' => 'edit'],
                    'delete-bar-items' => ['label' => 'Delete Bar Inventory Items', 'action' => 'delete'],
                ],
            ],
            'laundry' => [
                'label' => 'Laundry & Linen Inventory',
                'description' => 'Guest laundry orders, linen stock, and washing workflow',
                'permissions' => [
                    'view-laundry-orders' => ['label' => 'View Laundry Orders', 'action' => 'view'],
                    'manage-laundry-orders' => ['label' => 'Create & Update Laundry Orders', 'action' => 'create'],
                    'edit-laundry-orders' => ['label' => 'Edit Laundry Orders', 'action' => 'edit'],
                    'view-laundry-items' => ['label' => 'View Laundry & Linen Inventory', 'action' => 'view'],
                    'manage-laundry-items' => ['label' => 'Create Laundry Items & Add Stock', 'action' => 'create'],
                    'edit-laundry-items' => ['label' => 'Edit Laundry & Linen Items', 'action' => 'edit'],
                    'delete-laundry-items' => ['label' => 'Delete Laundry & Linen Items', 'action' => 'delete'],
                    'process-laundry' => ['label' => 'Process Washing & Linen Transfers', 'action' => 'manage'],
                ],
            ],
            'housekeeping' => [
                'label' => 'Housekeeping',
                'description' => 'Room cleaning tasks and daily linen pickups',
                'permissions' => [
                    'view-housekeeping-tasks' => ['label' => 'View Housekeeping Tasks & Linen Pickups', 'action' => 'view'],
                    'manage-housekeeping-tasks' => ['label' => 'Create Housekeeping Tasks', 'action' => 'create'],
                    'edit-housekeeping-tasks' => ['label' => 'Edit Housekeeping Tasks', 'action' => 'edit'],
                    'delete-housekeeping-tasks' => ['label' => 'Delete Housekeeping Tasks', 'action' => 'delete'],
                    'update-housekeeping-status' => ['label' => 'Update Housekeeping Task Status', 'action' => 'manage'],
                ],
            ],
            'incidents' => [
                'label' => 'Incidents & Issues',
                'description' => 'Guest and facility incident logging and updates',
                'permissions' => [
                    'view-incidents' => ['label' => 'View Incident Reports', 'action' => 'view'],
                    'manage-incidents' => ['label' => 'Log & Update Incident Status', 'action' => 'create'],
                    'edit-incidents' => ['label' => 'Edit Incident Reports', 'action' => 'edit'],
                    'delete-incidents' => ['label' => 'Delete Incident Reports', 'action' => 'delete'],
                ],
            ],
            'billing' => [
                'label' => 'Billing, Payments & Shifts',
                'description' => 'Guest bills, invoices, payment collection, and cashier drawers',
                'permissions' => [
                    'view-bills' => ['label' => 'View Bills & Invoices', 'action' => 'view'],
                    'generate-bills' => ['label' => 'Generate & Issue Bills', 'action' => 'create'],
                    'manage-payments' => ['label' => 'Record & Manage Payments', 'action' => 'manage'],
                    'view-shifts' => ['label' => 'View Cashier Shifts & Drawers', 'action' => 'view'],
                    'manage-shifts' => ['label' => 'Open & Close Cashier Shifts', 'action' => 'manage'],
                ],
            ],
            'reports' => [
                'label' => 'Dashboard, Reports & Audit',
                'description' => 'Operational dashboards, analytics, and audit trail',
                'permissions' => [
                    'view-dashboard' => ['label' => 'Access Main Dashboard', 'action' => 'view'],
                    'view-reports' => ['label' => 'View Financial & Guest Reports', 'action' => 'view'],
                    'view-department-reports' => ['label' => 'View Department Reports', 'action' => 'view'],
                    'view-audit-logs' => ['label' => 'View Audit Logs', 'action' => 'view'],
                    'delete-audit-logs' => ['label' => 'Clear Audit Logs', 'action' => 'delete'],
                ],
            ],
            'administration' => [
                'label' => 'User, Department & Approval Administration',
                'description' => 'Staff accounts, departments, roles, and item/stock approvals',
                'permissions' => [
                    'manage-users' => ['label' => 'View & Create Staff Users', 'action' => 'create'],
                    'edit-users' => ['label' => 'Edit Staff Users & Privileges', 'action' => 'edit'],
                    'delete-users' => ['label' => 'Delete Staff Users', 'action' => 'delete'],
                    'manage-departments' => ['label' => 'View & Create Departments', 'action' => 'create'],
                    'edit-departments' => ['label' => 'Edit Departments', 'action' => 'edit'],
                    'delete-departments' => ['label' => 'Delete Departments', 'action' => 'delete'],
                    'manage-roles' => ['label' => 'Manage Roles & Privileges', 'action' => 'manage'],
                    'approve-item-modifications' => ['label' => 'Approve Item & Stock Requests', 'action' => 'manage'],
                ],
            ],
        ];
    }

    /**
     * Flat list of all permission names defined in the catalog.
     *
     * @return array<int, string>
     */
    public static function allPermissionNames(): array
    {
        $names = [];
        foreach (self::groups() as $group) {
            foreach (array_keys($group['permissions']) as $name) {
                $names[] = $name;
            }
        }

        return $names;
    }

    /**
     * Default permissions recommended for each role.
     *
     * @return array<string, array<int, string>>
     */
    public static function roleDefaults(): array
    {
        return [
            'admin' => self::allPermissionNames(),
            'front_desk' => [
                'view-dashboard',
                'manage-bookings',
                'view-bookings',
                'edit-bookings',
                'delete-bookings',
                'manage-customers',
                'view-customers',
                'edit-customers',
                'delete-customers',
                'view-rooms',
                'update-room-status',
                'generate-bills',
                'view-bills',
                'manage-payments',
                'view-shifts',
                'manage-shifts',
                'view-reports',
                'view-kitchen-orders',
                'view-food-menu',
                'manage-food-menu',
                'edit-food-menu',
                'delete-food-menu',
                'view-laundry-orders',
                'view-bar-orders',
                'manage-bar-orders',
                'view-bar-items',
                'manage-bar-items',
                'edit-bar-items',
                'delete-bar-items',
                'manage-incidents',
                'view-incidents',
                'edit-incidents',
                'manage-housekeeping-tasks',
                'view-housekeeping-tasks',
                'edit-housekeeping-tasks',
                'delete-housekeeping-tasks',
                'update-housekeeping-status',
            ],
            'kitchen' => [
                'view-dashboard',
                'manage-kitchen-orders',
                'view-kitchen-orders',
                'manage-food-menu',
                'view-food-menu',
                'edit-food-menu',
                'delete-food-menu',
                'view-department-reports',
                'view-customers',
            ],
            'laundry' => [
                'view-dashboard',
                'manage-laundry-orders',
                'view-laundry-orders',
                'edit-laundry-orders',
                'view-department-reports',
                'view-customers',
                'view-laundry-items',
                'manage-laundry-items',
                'edit-laundry-items',
                'delete-laundry-items',
                'process-laundry',
            ],
            'housekeeping' => [
                'view-dashboard',
                'view-rooms',
                'update-room-status',
                'view-housekeeping-tasks',
                'update-housekeeping-status',
                'view-laundry-items',
            ],
            'management' => [
                'view-dashboard',
                'view-reports',
                'view-department-reports',
                'view-bookings',
                'view-bills',
                'view-customers',
                'view-rooms',
                'view-kitchen-orders',
                'view-food-menu',
                'manage-food-menu',
                'edit-food-menu',
                'delete-food-menu',
                'view-laundry-orders',
                'view-shifts',
                'view-audit-logs',
                'view-incidents',
                'view-housekeeping-tasks',
                'view-laundry-items',
            ],
            'bar' => [
                'view-dashboard',
                'manage-bar-orders',
                'view-bar-orders',
                'view-bar-items',
            ],
        ];
    }

    /**
     * Ensure schema column and all catalog permissions exist in the database.
     */
    public static function ensureReady(): void
    {
        try {
            if (Schema::hasTable('users') && !Schema::hasColumn('users', 'has_custom_permissions')) {
                Schema::table('users', function (Blueprint $table) {
                    $table->boolean('has_custom_permissions')->default(false)->after('is_active');
                });
            }

            if (!Schema::hasTable('permissions') || !Schema::hasTable('roles')) {
                return;
            }

            $allNames = self::allPermissionNames();
            $existing = Permission::where('guard_name', 'web')->pluck('name')->all();
            $missing = array_diff($allNames, $existing);

            if (!empty($missing)) {
                app(PermissionRegistrar::class)->forgetCachedPermissions();

                foreach ($missing as $permName) {
                    Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web']);
                }

                $adminRole = Role::where('name', 'admin')->where('guard_name', 'web')->first();
                if ($adminRole) {
                    $adminRole->givePermissionTo($missing);
                }

                foreach (self::roleDefaults() as $roleName => $rolePerms) {
                    if ($roleName === 'admin') {
                        continue;
                    }
                    $role = Role::where('name', $roleName)->where('guard_name', 'web')->first();
                    if ($role) {
                        $toGrant = array_intersect($missing, $rolePerms);
                        if (!empty($toGrant)) {
                            $role->givePermissionTo($toGrant);
                        }
                    }
                }

                app(PermissionRegistrar::class)->forgetCachedPermissions();
            }
        } catch (\Throwable $e) {
            // Do not crash on read-only/bootstrapping edge cases
        }
    }
}
