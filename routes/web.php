<?php

use App\Http\Controllers\BillController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FrontDeskController;
use App\Http\Controllers\HousekeepingTaskController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\KitchenOrderController;
use App\Http\Controllers\FoodItemController;
use App\Http\Controllers\LaundryOrderController;
use App\Http\Controllers\BarOrderController;
use App\Http\Controllers\BarItemController;
use App\Http\Controllers\LaundryItemController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\InventorySynchronizationController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ItemModificationApprovalController;
use App\Http\Controllers\UserGuideController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard (All authenticated staff; dashboard controller adapts data according to role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Simple Staff User Guide & PDF Download
    Route::get('/user-guide', [UserGuideController::class, 'index'])->name('user-guide.index');
    Route::get('/user-guide/pdf', [UserGuideController::class, 'downloadPdf'])->name('user-guide.pdf');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Shifts & Cashier Drawers
    Route::resource('shifts', ShiftController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/my-shift', [ShiftController::class, 'current'])->name('shifts.current');
    Route::post('/shifts/{shift}/close', [ShiftController::class, 'close'])->name('shifts.close');
    Route::get('/shifts/{shift}/print', [ShiftController::class, 'print'])->name('shifts.print');

    // Administration (Admin or users with user/department privileges)
    Route::middleware(['role_or_permission:admin|manage-users|edit-users|delete-users|manage-departments|edit-departments|delete-departments'])->group(function () {
        Route::resource('departments', DepartmentController::class)->except(['show']);
        Route::resource('users', UserController::class);
    });

    // Item Modification Approvals (Admin)
    Route::middleware(['role_or_permission:admin|approve-item-modifications'])->group(function () {
        Route::get('/approvals', [ItemModificationApprovalController::class, 'index'])->name('approvals.index');
        Route::post('/approvals/{approval}/approve', [ItemModificationApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{approval}/reject', [ItemModificationApprovalController::class, 'reject'])->name('approvals.reject');
    });

    // Audit Trail
    Route::middleware(['role_or_permission:admin|view-audit-logs'])->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::delete('/audit-logs/clear', [AuditLogController::class, 'clear'])->name('audit-logs.clear');
    });

    // Room Types & Room Management Configuration
    Route::middleware(['role_or_permission:admin|management|manage-rooms|edit-rooms|delete-rooms'])->group(function () {
        Route::resource('room-types', RoomTypeController::class);
    });

    // Rooms Management
    Route::middleware(['role_or_permission:admin|management|front_desk|housekeeping|manage-rooms|edit-rooms|delete-rooms|view-rooms|update-room-status'])->group(function () {
        Route::resource('rooms', RoomController::class);
        Route::patch('rooms/{room}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');
    });

    // Phone duplicate lookup (used by guest forms, kitchen & bar walk-ins)
    Route::middleware(['role_or_permission:admin|management|front_desk|kitchen|bar|manage-customers|edit-customers|delete-customers|view-customers|manage-kitchen-orders|manage-bar-orders'])->group(function () {
        Route::get('api/customers/check-phone', [CustomerController::class, 'checkPhone'])->name('customers.check-phone');
    });

    // Customers & Organizations
    Route::middleware(['role_or_permission:admin|management|front_desk|manage-customers|edit-customers|delete-customers|view-customers'])->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('organizations', OrganizationController::class);
        Route::get('organizations/{organization}/receipt', [OrganizationController::class, 'receipt'])->name('organizations.receipt');
    });

    // Front Desk, Bookings, Incidents, Billing & Payments
    Route::middleware(['role_or_permission:admin|management|front_desk|housekeeping|manage-bookings|edit-bookings|delete-bookings|view-bookings|update-room-status|update-housekeeping-status'])->group(function () {
        Route::resource('bookings', BookingController::class);
        Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
        Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');
        Route::patch('bookings/{booking}/extend', [BookingController::class, 'extendStay'])->name('bookings.extend');

        Route::get('/frontdesk', [FrontDeskController::class, 'index'])->name('frontdesk.index');
        Route::get('/frontdesk/search', [FrontDeskController::class, 'search'])->name('frontdesk.search');
    });

    // Incidents
    Route::middleware(['role_or_permission:admin|management|front_desk|manage-incidents|edit-incidents|delete-incidents|view-incidents'])->group(function () {
        Route::resource('incidents', IncidentController::class);
        Route::patch('incidents/{incident}/status', [IncidentController::class, 'updateStatus'])->name('incidents.updateStatus');
    });

    // Billing & Payments
    Route::middleware(['role_or_permission:admin|management|front_desk|generate-bills|view-bills|manage-payments'])->group(function () {
        Route::resource('bills', BillController::class)->except(['edit', 'update', 'destroy']);
        Route::post('bills/{bill}/payment', [BillController::class, 'recordPayment'])->name('bills.payment');
        Route::get('bills/{bill}/invoice', [BillController::class, 'invoice'])->name('bills.invoice');
    });

    // General Financial & Guest Reports
    Route::middleware(['role_or_permission:admin|management|front_desk|view-reports'])->prefix('reports')->name('reports.')->group(function () {
        Route::get('daily-sales', [ReportController::class, 'dailySales'])->name('daily-sales');
        Route::get('accommodation', [ReportController::class, 'accommodation'])->name('accommodation');
        Route::get('department', [ReportController::class, 'department'])->name('department');
        Route::get('customers', [ReportController::class, 'customers'])->name('customers');
        Route::get('customers/export', [ReportController::class, 'exportCustomersExcel'])->name('customers.export');
    });

    // Kitchen Department
    Route::middleware(['role_or_permission:admin|management|front_desk|kitchen|manage-kitchen-orders|view-kitchen-orders|manage-food-menu|edit-food-menu|delete-food-menu|view-food-menu'])->group(function () {
        Route::resource('food-menu', FoodItemController::class);
        Route::get('api/food-menu/{foodItem}', [FoodItemController::class, 'details'])->name('food-menu.details');
        Route::resource('kitchen', KitchenOrderController::class)->except(['edit', 'update', 'destroy']);
        Route::patch('kitchen/{kitchen}/status', [KitchenOrderController::class, 'updateStatus'])->name('kitchen.updateStatus');
        Route::get('reports/kitchen', [ReportController::class, 'kitchen'])->name('reports.kitchen');
    });

    // Laundry Department
    Route::middleware(['role_or_permission:admin|management|front_desk|laundry|manage-laundry-orders|edit-laundry-orders|view-laundry-orders|manage-laundry-items|edit-laundry-items|delete-laundry-items|view-laundry-items'])->group(function () {
        Route::resource('laundry-items', LaundryItemController::class);
        Route::resource('laundry', LaundryOrderController::class)->except(['edit', 'destroy']);
        Route::patch('laundry/{laundry}/status', [LaundryOrderController::class, 'updateStatus'])->name('laundry.updateStatus');
        Route::get('reports/laundry', [ReportController::class, 'laundry'])->name('reports.laundry');
    });

    // Bar Department
    Route::middleware(['role_or_permission:admin|management|front_desk|bar|manage-bar-orders|view-bar-orders|manage-bar-items|edit-bar-items|delete-bar-items|view-bar-items'])->group(function () {
        Route::resource('bar-items', BarItemController::class);
        Route::get('api/bar-items/{barItem}', [BarItemController::class, 'details'])->name('bar-items.details');
        Route::resource('bar', BarOrderController::class)->except(['edit', 'update', 'destroy']);
        Route::patch('bar/{bar}/status', [BarOrderController::class, 'updateStatus'])->name('bar.updateStatus');
        Route::get('reports/bar', [ReportController::class, 'bar'])->name('reports.bar');
    });

    // Housekeeping Department
    Route::middleware(['role_or_permission:admin|management|front_desk|housekeeping|manage-housekeeping-tasks|edit-housekeeping-tasks|delete-housekeeping-tasks|view-housekeeping-tasks'])->group(function () {
        Route::resource('housekeeping', HousekeepingTaskController::class);
        Route::patch('housekeeping/{housekeeping}/status', [HousekeepingTaskController::class, 'updateStatus'])->name('housekeeping.updateStatus');
    });

    // Inventory Synchronization
    Route::middleware(['role_or_permission:admin|management|front_desk|laundry|housekeeping|manage-laundry-items|view-housekeeping-tasks'])->group(function () {
        Route::group(['prefix' => 'inventory-sync', 'as' => 'inventory-sync.'], function () {
            Route::post('/issue-daily', [InventorySynchronizationController::class, 'issueDaily'])->name('issue-daily');
            Route::post('/collect-dirty', [InventorySynchronizationController::class, 'collectDirty'])->name('collect-dirty');
            Route::post('/request-clean', [InventorySynchronizationController::class, 'requestClean'])->name('request-clean');
            Route::post('/approve-request/{transaction}', [InventorySynchronizationController::class, 'approveRequest'])->name('approve-request');
            Route::post('/deny-request/{transaction}', [InventorySynchronizationController::class, 'denyRequest'])->name('deny-request');
            Route::post('/mark-clean', [InventorySynchronizationController::class, 'markAsClean'])->name('mark-clean');
            Route::post('/restock', [InventorySynchronizationController::class, 'restock'])->name('restock');
            Route::get('/request-report', [InventorySynchronizationController::class, 'requestReport'])->name('request-report');
        });
    });
});

require __DIR__ . '/auth.php';
