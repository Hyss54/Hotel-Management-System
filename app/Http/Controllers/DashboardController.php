<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\KitchenOrder;
use App\Models\LaundryOrder;
use App\Models\Payment;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Redirect Front Desk and Housekeeping to their specific "Dashboards"
        if ($user->hasRole('front_desk')) {
            return redirect()->route('frontdesk.index');
        }

        if ($user->hasRole('housekeeping')) {
            return redirect()->route('housekeeping.index');
        }

        $isBar      = $user->hasRole('bar');
        $isKitchen  = $user->hasRole('kitchen');
        $isLaundry  = $user->hasRole('laundry');
        $isRestricted = $isBar || $isKitchen || $isLaundry;

        // Date ranges
        $weekStart = now()->startOfWeek(); // Monday 00:00
        $weekEnd   = now()->endOfWeek();   // Sunday 23:59

        // Bills collections (avoid repeated queries)
        $billsToday = \App\Models\Bill::whereDate('issued_at', today())->get();
        $billsWeek  = \App\Models\Bill::whereBetween('issued_at', [$weekStart, $weekEnd])->get();

        // Base Data
        $data = [
            'total_rooms'      => Room::where('is_active', true)->count(),
            'available_rooms'  => Room::where('status', 'available')->where('is_active', true)->count(),
            'occupied_rooms'   => Room::where('status', 'occupied')->count(),
            'maintenance_rooms'=> Room::where('status', 'maintenance')->count(),
            'checkins_today'   => Booking::whereDate('checked_in_at', today())->where('status', 'checked_in')->count(),
            'checkouts_today'  => Booking::whereDate('checked_out_at', today())->where('status', 'checked_out')->count(),
            'active_guests'    => Booking::where('status', 'checked_in')->count(),
            'total_customers'  => Customer::count(),

            // Revenue today — defaults
            'accommodation_today' => 0,
            'kitchen_today'       => 0,
            'laundry_today'       => 0,
            'bar_today'           => 0,
            'other_today'         => (float) $billsToday->sum('other_charges'),
            'payments_today'      => 0,

            // Revenue this week — defaults
            'accommodation_week'  => 0,
            'kitchen_week'        => 0,
            'laundry_week'        => 0,
            'bar_week'            => 0,
            'other_week'          => 0,
            'payments_week'       => 0,
            'total_revenue_week'  => 0,

            // Recent bookings
            'recent_bookings' => Booking::with(['customer', 'room.roomType'])
                ->latest()->limit(8)->get(),
        ];

        // ── Kitchen ──────────────────────────────────────────────────────
        if (!$isRestricted || $isKitchen) {
            $data['kitchen_today'] = (float) KitchenOrder::whereDate('created_at', today())
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['kitchen_today'] += (float) \App\Models\Bill::whereDate('issued_at', today())
                ->whereNull('booking_id')->sum('kitchen_charge');

            $data['kitchen_week'] = (float) KitchenOrder::whereBetween('created_at', [$weekStart, $weekEnd])
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['kitchen_week'] += (float) $billsWeek->whereNull('booking_id')->sum('kitchen_charge');
        }

        // ── Laundry ──────────────────────────────────────────────────────
        if (!$isRestricted || $isLaundry) {
            $data['laundry_today'] = (float) LaundryOrder::whereDate('created_at', today())
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['laundry_today'] += (float) \App\Models\Bill::whereDate('issued_at', today())
                ->whereNull('booking_id')->sum('laundry_charge');

            $data['laundry_week'] = (float) LaundryOrder::whereBetween('created_at', [$weekStart, $weekEnd])
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['laundry_week'] += (float) $billsWeek->whereNull('booking_id')->sum('laundry_charge');
        }

        // ── Bar ──────────────────────────────────────────────────────────
        if (!$isRestricted || $isBar) {
            $data['bar_today'] = (float) \App\Models\BarOrder::whereDate('created_at', today())
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['bar_today'] += (float) \App\Models\Bill::whereDate('issued_at', today())
                ->whereNull('booking_id')->sum('bar_charge');

            $data['bar_week'] = (float) \App\Models\BarOrder::whereBetween('created_at', [$weekStart, $weekEnd])
                ->where('status', '!=', 'cancelled')->sum('total_amount');
            $data['bar_week'] += (float) $billsWeek->whereNull('booking_id')->sum('bar_charge');
        }

        // ── Accommodation & Payments (unrestricted roles only) ────────────
        if (!$isRestricted) {
            $data['accommodation_today'] = (float) Booking::where(function ($q) {
                $q->whereDate('checked_out_at', today())->where('status', 'checked_out')
                  ->orWhere(fn($q2) => $q2->whereDate('checked_in_at', today())->where('status', 'checked_in'));
            })->sum('room_charge');
            $data['accommodation_today'] += (float) \App\Models\Bill::whereDate('issued_at', today())
                ->whereNull('booking_id')->sum('room_charge');

            $data['payments_today'] = (float) Payment::whereDate('paid_at', today())->sum('amount');

            $data['accommodation_week'] = (float) Booking::where(function ($q) use ($weekStart, $weekEnd) {
                $q->whereBetween('checked_out_at', [$weekStart, $weekEnd])->where('status', 'checked_out')
                  ->orWhere(fn($q2) => $q2->whereBetween('checked_in_at', [$weekStart, $weekEnd])->where('status', 'checked_in'));
            })->sum('room_charge');
            $data['accommodation_week'] += (float) $billsWeek->whereNull('booking_id')->sum('room_charge');

            $data['other_week']    = (float) $billsWeek->sum('other_charges');
            $data['payments_week'] = (float) Payment::whereBetween('paid_at', [$weekStart, $weekEnd])->sum('amount');
        }

        // ── Totals ────────────────────────────────────────────────────────
        $data['total_collections_today'] = $data['payments_today'];
        $data['total_revenue_today']     = $data['accommodation_today'] + $data['kitchen_today']
                                         + $data['laundry_today']       + $data['bar_today']
                                         + $data['other_today'];
        $data['total_revenue_week']      = $data['accommodation_week'] + $data['kitchen_week']
                                         + $data['laundry_week']       + $data['bar_week']
                                         + $data['other_week'];

        // ── Today pie chart ───────────────────────────────────────────────
        $chart_labels = [];
        $chart_values = [];
        $chart_colors = [];

        if (!$isRestricted) {
            $chart_labels[] = 'Accommodation'; $chart_values[] = $data['accommodation_today']; $chart_colors[] = '#3b82f6';
        }
        if (!$isRestricted || $isKitchen) {
            $chart_labels[] = 'Kitchen'; $chart_values[] = $data['kitchen_today']; $chart_colors[] = '#eab308';
        }
        if (!$isRestricted || $isLaundry) {
            $chart_labels[] = 'Laundry'; $chart_values[] = $data['laundry_today']; $chart_colors[] = '#10b981';
        }
        if (!$isRestricted || $isBar) {
            $chart_labels[] = 'Bar'; $chart_values[] = $data['bar_today']; $chart_colors[] = '#ef4444';
        }
        if (!$isRestricted) {
            $chart_labels[] = 'Other'; $chart_values[] = $data['other_today']; $chart_colors[] = '#6366f1';
        }

        $data['chart_data'] = [
            'labels' => $chart_labels,
            'values' => $chart_values,
            'colors' => $chart_colors,
        ];

        // ── Weekly bar chart — daily revenue for the last 7 days ──────────
        $weeklyDayLabels  = [];
        $weeklyDayRevenue = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = now()->subDays($i);
            $weeklyDayLabels[] = $day->format('D d');  // e.g. "Mon 30"

            $dayRevenue = 0;

            if (!$isRestricted) {
                $dayRevenue += (float) Booking::where(function ($q) use ($day) {
                    $q->whereDate('checked_out_at', $day)->where('status', 'checked_out')
                      ->orWhere(fn($q2) => $q2->whereDate('checked_in_at', $day)->where('status', 'checked_in'));
                })->sum('room_charge');
                $dayRevenue += (float) \App\Models\Bill::whereDate('issued_at', $day)->sum('other_charges');
            }
            if (!$isRestricted || $isKitchen) {
                $dayRevenue += (float) KitchenOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }
            if (!$isRestricted || $isLaundry) {
                $dayRevenue += (float) LaundryOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }
            if (!$isRestricted || $isBar) {
                $dayRevenue += (float) \App\Models\BarOrder::whereDate('created_at', $day)
                    ->where('status', '!=', 'cancelled')->sum('total_amount');
            }

            $weeklyDayRevenue[] = round($dayRevenue, 2);
        }

        $data['weekly_chart_data'] = [
            'labels' => $weeklyDayLabels,
            'values' => $weeklyDayRevenue,
        ];

        return view('dashboard', $data);
    }
}
