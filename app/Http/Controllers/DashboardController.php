<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BarItem;
use App\Models\BarOrder;
use App\Models\Bill;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\FoodItem;
use App\Models\HousekeepingTask;
use App\Models\Incident;
use App\Models\InventoryTransaction;
use App\Models\ItemModificationRequest;
use App\Models\KitchenOrder;
use App\Models\LaundryItem;
use App\Models\LaundryOrder;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $isExecutive = $user->spatieHasAnyRole(['admin', 'management'])
            || ($user->department && strtolower($user->department->name) === 'management');

        if (!$isExecutive) {
            if ($user->hasRole('front_desk')) {
                return redirect()->route('frontdesk.index');
            }

            if ($user->hasRole('housekeeping')) {
                return redirect()->route('housekeeping.index');
            }

            foreach (['kitchen', 'bar', 'laundry'] as $deptRole) {
                if ($user->hasRole($deptRole)) {
                    return view('dashboards.department', $this->buildDepartmentDashboard($deptRole));
                }
            }
        }

        return view('dashboard', $this->buildExecutiveDashboard($user));
    }

    /**
     * Build Super Admin / Management executive dashboard data.
     *
     * @return array<string, mixed>
     */
    private function buildExecutiveDashboard(User $user): array
    {
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $todayRev = $this->calculateRevenuePeriod($todayStart, $todayEnd);
        $weekRev = $this->calculateRevenuePeriod($weekStart, $weekEnd);
        $monthRev = $this->calculateRevenuePeriod($monthStart, $monthEnd);

        $totalRooms = Room::where('is_active', true)->count();
        $availableRooms = Room::where('status', 'available')->where('is_active', true)->count();
        $occupiedRooms = Room::where('status', 'occupied')->where('is_active', true)->count();
        $reservedRooms = Room::where('status', 'reserved')->where('is_active', true)->count();
        $dirtyRooms = Room::where('status', 'dirty')->where('is_active', true)->count();
        $cleaningRooms = Room::where('status', 'cleaning')->where('is_active', true)->count();
        $maintenanceRooms = Room::where('status', 'maintenance')->where('is_active', true)->count();
        $occupancyRate = $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100, 1) : 0;

        $paymentMethodsToday = [
            'cash' => (float) Payment::whereBetween('paid_at', [$todayStart, $todayEnd])->where('method', 'cash')->sum('amount'),
            'mobile_money' => (float) Payment::whereBetween('paid_at', [$todayStart, $todayEnd])->where('method', 'mobile_money')->sum('amount'),
            'card' => (float) Payment::whereBetween('paid_at', [$todayStart, $todayEnd])->where('method', 'card')->sum('amount'),
            'bank_transfer' => (float) Payment::whereBetween('paid_at', [$todayStart, $todayEnd])->where('method', 'bank_transfer')->sum('amount'),
        ];

        $weeklySeries = $this->buildWeeklySeries(null);

        return [
            'is_super_admin' => $user->spatieHasRole('admin'),
            'total_rooms' => $totalRooms,
            'available_rooms' => $availableRooms,
            'occupied_rooms' => $occupiedRooms,
            'reserved_rooms' => $reservedRooms,
            'dirty_rooms' => $dirtyRooms,
            'cleaning_rooms' => $cleaningRooms,
            'maintenance_rooms' => $maintenanceRooms,
            'occupancy_rate' => $occupancyRate,

            'checkins_today' => Booking::whereDate('checked_in_at', today())->where('status', 'checked_in')->count(),
            'checkouts_today' => Booking::whereDate('checked_out_at', today())->where('status', 'checked_out')->count(),
            'arrivals_due_today' => Booking::whereDate('check_in_date', today())->where('status', 'reserved')->count(),
            'departures_due_today' => Booking::whereDate('check_out_date', today())->where('status', 'checked_in')->count(),
            'active_guests' => Booking::where('status', 'checked_in')->count(),
            'reserved_bookings_count' => Booking::where('status', 'reserved')->count(),
            'total_customers' => Customer::where('is_active', true)->count(),

            // Today financials
            'accommodation_today' => $todayRev['accommodation'],
            'kitchen_today' => $todayRev['kitchen'],
            'laundry_today' => $todayRev['laundry'],
            'bar_today' => $todayRev['bar'],
            'other_today' => $todayRev['other'],
            'payments_today' => $todayRev['payments'],
            'total_collections_today' => $todayRev['payments'],
            'total_revenue_today' => $todayRev['total'],

            // Week financials
            'accommodation_week' => $weekRev['accommodation'],
            'kitchen_week' => $weekRev['kitchen'],
            'laundry_week' => $weekRev['laundry'],
            'bar_week' => $weekRev['bar'],
            'other_week' => $weekRev['other'],
            'payments_week' => $weekRev['payments'],
            'total_revenue_week' => $weekRev['total'],

            // Month financials
            'accommodation_month' => $monthRev['accommodation'],
            'kitchen_month' => $monthRev['kitchen'],
            'laundry_month' => $monthRev['laundry'],
            'bar_month' => $monthRev['bar'],
            'other_month' => $monthRev['other'],
            'payments_month' => $monthRev['payments'],
            'total_revenue_month' => $monthRev['total'],

            // Receivables & payment methods
            'outstanding_balance' => (float) Bill::whereIn('status', ['issued', 'partial'])->where('balance', '>', 0)->sum('balance'),
            'unpaid_bills_count' => Bill::whereIn('status', ['issued', 'partial'])->where('balance', '>', 0)->count(),
            'payment_methods_today' => $paymentMethodsToday,

            // Governance & live department queues
            'pending_approvals_count' => ItemModificationRequest::where('status', 'pending')->count()
                + InventoryTransaction::where('transaction_type', 'restock')->where('status', 'pending')->count(),
            'open_incidents_count' => Incident::where('status', '!=', 'resolved')->count(),
            'emergency_incidents_count' => Incident::where('status', '!=', 'resolved')->whereIn('severity', ['high', 'emergency'])->count(),
            'pending_kitchen_orders' => KitchenOrder::whereIn('status', ['pending', 'preparing'])->count(),
            'pending_laundry_orders' => LaundryOrder::whereIn('status', ['pending', 'in_progress', 'done'])->count(),
            'pending_bar_orders' => BarOrder::where('status', 'pending')->count(),
            'pending_housekeeping_tasks' => HousekeepingTask::whereIn('status', ['pending', 'in_progress'])->count(),
            'pending_linen_requests' => InventoryTransaction::where('status', 'pending')->count(),
            'low_stock_bar_count' => BarItem::where('is_active', true)->where('stock_quantity', '<=', 5)->count(),
            'low_stock_laundry_count' => LaundryItem::where('is_active', true)->whereColumn('stock_quantity', '<=', 'min_stock_level')->count(),

            // Staff shifts, audit trail & recent bookings
            'open_shifts' => Shift::with('user')->where('status', 'open')->latest('opened_at')->get(),
            'total_staff_count' => User::where('is_active', true)->count(),
            'recent_audits' => $user->can('view-audit-logs')
                ? AuditLog::with('user')->latest()->limit(6)->get()
                : collect(),
            'recent_bookings' => Booking::with(['customer', 'room.roomType'])->latest()->limit(7)->get(),

            'chart_data' => [
                'labels' => ['Accommodation', 'Kitchen', 'Laundry', 'Bar', 'Other'],
                'values' => [
                    $todayRev['accommodation'],
                    $todayRev['kitchen'],
                    $todayRev['laundry'],
                    $todayRev['bar'],
                    $todayRev['other'],
                ],
                'colors' => ['#3b82f6', '#eab308', '#10b981', '#ef4444', '#6366f1'],
            ],
            'weekly_chart_data' => $weeklySeries,
        ];
    }

    /**
     * Build a focused operational dashboard for kitchen, bar, or laundry staff.
     *
     * @return array<string, mixed>
     */
    private function buildDepartmentDashboard(string $department): array
    {
        $configs = [
            'kitchen' => [
                'title' => 'Kitchen Operations',
                'subtitle' => 'Monitor incoming food orders, track preparation progress, and manage the food menu.',
                'badge' => 'Kitchen Staff',
                'color' => 'warning',
                'icon' => 'fa-utensils',
                'model' => KitchenOrder::class,
                'active_statuses' => ['pending', 'preparing'],
                'in_progress_statuses' => ['preparing'],
                'completed_statuses' => ['served'],
                'status_options' => [
                    'pending' => 'Pending',
                    'preparing' => 'Preparing',
                    'served' => 'Served',
                    'cancelled' => 'Cancelled',
                ],
                'update_route' => 'kitchen.updateStatus',
                'show_route' => 'kitchen.show',
                'index_route' => 'kitchen.index',
                'create_route' => 'kitchen.create',
                'secondary_route' => 'food-menu.index',
                'secondary_label' => 'Food Menu',
                'secondary_icon' => 'fa-book-open',
                'report_route' => 'reports.kitchen',
            ],
            'bar' => [
                'title' => 'Bar Operations',
                'subtitle' => 'Fulfill guest drink orders, watch bar stock levels, and monitor bar sales.',
                'badge' => 'Bar Staff',
                'color' => 'danger',
                'icon' => 'fa-glass-martini-alt',
                'model' => BarOrder::class,
                'active_statuses' => ['pending'],
                'in_progress_statuses' => [],
                'completed_statuses' => ['served'],
                'status_options' => [
                    'pending' => 'Pending',
                    'served' => 'Served',
                    'cancelled' => 'Cancelled',
                ],
                'update_route' => 'bar.updateStatus',
                'show_route' => 'bar.show',
                'index_route' => 'bar.index',
                'create_route' => 'bar.create',
                'secondary_route' => 'bar-items.index',
                'secondary_label' => 'Bar Inventory',
                'secondary_icon' => 'fa-boxes',
                'report_route' => 'reports.bar',
            ],
            'laundry' => [
                'title' => 'Laundry Operations',
                'subtitle' => 'Process guest laundry requests, fulfill housekeeping linen requests, and sync charges.',
                'badge' => 'Laundry Staff',
                'color' => 'success',
                'icon' => 'fa-tshirt',
                'model' => LaundryOrder::class,
                'active_statuses' => ['pending', 'in_progress', 'done'],
                'in_progress_statuses' => ['in_progress', 'done'],
                'completed_statuses' => ['delivered'],
                'status_options' => [
                    'pending' => 'Pending',
                    'in_progress' => 'In Progress',
                    'done' => 'Done / Ready',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ],
                'update_route' => 'laundry.updateStatus',
                'show_route' => 'laundry.show',
                'index_route' => 'laundry.index',
                'create_route' => 'laundry.create',
                'secondary_route' => 'laundry-items.index',
                'secondary_label' => 'Laundry Inventory',
                'secondary_icon' => 'fa-boxes',
                'report_route' => 'reports.laundry',
            ],
        ];

        $cfg = $configs[$department];
        $model = $cfg['model'];
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $pendingCount = $model::where('status', 'pending')->count();
        $inProgressCount = !empty($cfg['in_progress_statuses'])
            ? $model::whereIn('status', $cfg['in_progress_statuses'])->count()
            : 0;
        $completedTodayCount = $model::whereDate('created_at', today())
            ->whereIn('status', $cfg['completed_statuses'])
            ->count();

        $revenueToday = (float) $model::whereDate('created_at', today())
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');
        $revenueWeek = (float) $model::whereBetween('created_at', [$weekStart, $weekEnd])
            ->where('status', '!=', 'cancelled')
            ->sum('total_amount');

        $activeOrders = $model::with(['customer', 'booking.room', 'items'])
            ->whereIn('status', $cfg['active_statuses'])
            ->orderBy('created_at')
            ->limit(12)
            ->get();

        $recentCompleted = $model::with(['customer', 'booking.room'])
            ->whereIn('status', $cfg['completed_statuses'])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $extra = [];
        if ($department === 'bar') {
            $extra['low_stock_items'] = BarItem::where('is_active', true)
                ->where('stock_quantity', '<=', 5)
                ->orderBy('stock_quantity')
                ->limit(8)
                ->get();
            $extra['expiring_items'] = BarItem::where('is_active', true)
                ->whereNotNull('expiry_date')
                ->whereDate('expiry_date', '<=', now()->addDays(7))
                ->orderBy('expiry_date')
                ->limit(6)
                ->get();
        } elseif ($department === 'laundry') {
            $extra['pending_linen_requests'] = InventoryTransaction::with(['item', 'creator'])
                ->where('status', 'pending')
                ->latest()
                ->limit(8)
                ->get();
            $extra['low_stock_items'] = LaundryItem::where('is_active', true)
                ->whereColumn('stock_quantity', '<=', 'min_stock_level')
                ->orderBy('stock_quantity')
                ->limit(8)
                ->get();
        } elseif ($department === 'kitchen') {
            $extra['active_menu_count'] = FoodItem::where('is_active', true)->count();
            $extra['menu_categories_count'] = FoodItem::where('is_active', true)
                ->whereNotNull('category')
                ->distinct('category')
                ->count('category');
        }

        return array_merge([
            'department' => $department,
            'config' => $cfg,
            'pending_count' => $pendingCount,
            'in_progress_count' => $inProgressCount,
            'completed_today_count' => $completedTodayCount,
            'revenue_today' => $revenueToday,
            'revenue_week' => $revenueWeek,
            'active_orders' => $activeOrders,
            'recent_completed' => $recentCompleted,
            'weekly_chart_data' => $this->buildWeeklySeries($department),
        ], $extra);
    }

    /**
     * Compute revenue and payment totals across a date range.
     *
     * @return array<string, float>
     */
    private function calculateRevenuePeriod(Carbon $start, Carbon $end): array
    {
        $manualBills = Bill::whereBetween('issued_at', [$start, $end])->whereNull('booking_id')->get();
        $allBillsOther = (float) Bill::whereBetween('issued_at', [$start, $end])->sum('other_charges');

        $accommodation = (float) Booking::where(function ($q) use ($start, $end) {
            $q->whereBetween('checked_out_at', [$start, $end])->where('status', 'checked_out')
                ->orWhere(fn ($q2) => $q2->whereBetween('checked_in_at', [$start, $end])->where('status', 'checked_in'));
        })->sum('room_charge') + (float) $manualBills->sum('room_charge');

        $kitchen = (float) KitchenOrder::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')->sum('total_amount')
            + (float) $manualBills->sum('kitchen_charge');

        $laundry = (float) LaundryOrder::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')->sum('total_amount')
            + (float) $manualBills->sum('laundry_charge');

        $bar = (float) BarOrder::whereBetween('created_at', [$start, $end])
            ->where('status', '!=', 'cancelled')->sum('total_amount')
            + (float) $manualBills->sum('bar_charge');

        $payments = (float) Payment::whereBetween('paid_at', [$start, $end])->sum('amount');

        return [
            'accommodation' => $accommodation,
            'kitchen' => $kitchen,
            'laundry' => $laundry,
            'bar' => $bar,
            'other' => $allBillsOther,
            'payments' => $payments,
            'total' => $accommodation + $kitchen + $laundry + $bar + $allBillsOther,
        ];
    }

    /**
     * Build last 7 days revenue bar chart series (all departments or a single department).
     *
     * @return array{labels: array<int, string>, values: array<int, float>}
     */
    private function buildWeeklySeries(?string $onlyDepartment): array
    {
        $labels = [];
        $values = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $labels[] = $day->format('D d');

            $dayRevenue = 0.0;

            if ($onlyDepartment === null) {
                $dayRevenue += (float) Booking::where(function ($q) use ($day) {
                    $q->whereDate('checked_out_at', $day)->where('status', 'checked_out')
                        ->orWhere(fn ($q2) => $q2->whereDate('checked_in_at', $day)->where('status', 'checked_in'));
                })->sum('room_charge');
                $dayRevenue += (float) Bill::whereDate('issued_at', $day)->sum('other_charges');
            }

            if ($onlyDepartment === null || $onlyDepartment === 'kitchen') {
                $dayRevenue += (float) KitchenOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }
            if ($onlyDepartment === null || $onlyDepartment === 'laundry') {
                $dayRevenue += (float) LaundryOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }
            if ($onlyDepartment === null || $onlyDepartment === 'bar') {
                $dayRevenue += (float) BarOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }

            $values[] = round($dayRevenue, 2);
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
