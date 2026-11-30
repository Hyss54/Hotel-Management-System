<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\KitchenOrder;
use App\Models\LaundryOrder;
use App\Models\BarOrder;
use App\Models\Payment;
use App\Models\Organization;
use App\Models\Room;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function dailySales(Request $request)
    {
        $date = $request->date ? \Carbon\Carbon::parse($request->date) : today();
        $period = $request->period ?? 'daily';

        switch ($period) {
            case 'weekly':
                $start = $date->copy()->startOfWeek();
                $end = $date->copy()->endOfWeek();
                $label = "Week of " . $start->format('M d') . ' - ' . $end->format('M d, Y');
                break;
            case 'monthly':
                $start = $date->copy()->startOfMonth();
                $end = $date->copy()->endOfMonth();
                $label = $start->format('F Y');
                break;
            case 'yearly':
                $start = $date->copy()->startOfYear();
                $end = $date->copy()->endOfYear();
                $label = $start->format('Y');
                break;
            default:
                $start = $date->copy()->startOfDay();
                $end = $date->copy()->endOfDay();
                $label = $date->format('F d, Y');
                break;
        }

        $data = [
            'date' => $date,
            'period' => $period,
            'label' => $label,
            'accommodation' => Booking::whereBetween('checked_out_at', [$start, $end])->where('status', 'checked_out')->sum('room_charge'),
            'kitchen' => KitchenOrder::whereBetween('created_at', [$start, $end])->where('status', '!=', 'cancelled')->sum('total_amount'),
            'laundry' => LaundryOrder::whereBetween('created_at', [$start, $end])->where('status', '!=', 'cancelled')->sum('total_amount'),
            'bar' => BarOrder::whereBetween('created_at', [$start, $end])->where('status', '!=', 'cancelled')->sum('total_amount'),
            'payments' => Payment::whereBetween('paid_at', [$start, $end])->sum('amount'),
            'checkIns' => Booking::whereBetween('checked_in_at', [$start, $end])->count(),
            'checkOuts' => Booking::whereBetween('checked_out_at', [$start, $end])->count(),
        ];
        $data['total'] = $data['accommodation'] + $data['kitchen'] + $data['laundry'] + $data['bar'];
        return view('reports.daily-sales', $data);
    }

    public function accommodation(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from) : now()->startOfMonth();
        $to = $request->to ? \Carbon\Carbon::parse($request->to) : now()->endOfMonth();
        $bookings = Booking::with(['customer', 'room.roomType'])
            ->whereBetween('check_in_date', [$from, $to])
            ->latest()->paginate(30)->withQueryString();
        return view('reports.accommodation', compact('bookings', 'from', 'to'));
    }

    public function department(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from) : now()->startOfMonth();
        $to = $request->to ? \Carbon\Carbon::parse($request->to) : now()->endOfMonth();
        $data = [
            'from' => $from,
            'to' => $to,
            'accommodation' => Booking::whereBetween('check_in_date', [$from, $to])->where('status', '!=', 'cancelled')->sum('room_charge'),
            'kitchen' => KitchenOrder::whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled')->sum('total_amount'),
            'laundry' => LaundryOrder::whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled')->sum('total_amount'),
            'bar' => BarOrder::whereBetween('created_at', [$from, $to])->where('status', '!=', 'cancelled')->sum('total_amount'),
        ];
        $data['total'] = $data['accommodation'] + $data['kitchen'] + $data['laundry'] + $data['bar'];
        return view('reports.department', $data);
    }

    public function customers(Request $request)
    {
        $query = Booking::with(['customer.organization', 'room.roomType'])->latest('check_in_date');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('customer.organization', function ($oq) use ($search) {
                      $oq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('check_in_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('check_out_date', '<=', $request->to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('organization_id')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('organization_id', $request->organization_id);
            });
        }

        $bookings = $query->paginate(30)->withQueryString();
        $organizations = Organization::orderBy('name')->get();

        return view('reports.customers', compact('bookings', 'organizations'));
    }

    public function exportCustomersExcel(Request $request)
    {
        $query = Booking::with(['customer.organization', 'room.roomType'])->latest('check_in_date');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_number', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  })
                  ->orWhereHas('customer.organization', function ($oq) use ($search) {
                      $oq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('check_in_date', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('check_out_date', '<=', $request->to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('organization_id')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('organization_id', $request->organization_id);
            });
        }

        $bookings = $query->get();

        $fileName = 'Guest_Report_' . now()->format('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = [
            'Booking Ref',
            'Guest Name',
            'Contact Phone',
            'Contact Email',
            'Guest Type',
            'Organization',
            'Room Number',
            'Room Type',
            'Check-In Date',
            'Check-Out Date',
            'Nights',
            'Adults',
            'Children',
            'Status',
            'Room Charge (GHS)',
        ];

        $callback = function () use ($bookings, $columns) {
            $file = fopen('php://output', 'w');
            // Write UTF-8 BOM so Microsoft Excel opens cleanly with proper unicode support
            fputs($file, "\xEF\xBB\xBF");
            fputcsv($file, $columns);

            $sanitize = function (array $row): array {
                return array_map(function ($val) {
                    $str = (string) ($val ?? '');
                    if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"])) {
                        return "'" . $str;
                    }
                    return $str;
                }, $row);
            };

            foreach ($bookings as $booking) {
                $customer = $booking->customer;
                $room = $booking->room;
                $orgName = $customer?->organization?->name ?? ($customer?->type === 'organization' ? 'Corporate' : 'Individual');

                fputcsv($file, $sanitize([
                    $booking->booking_number,
                    $customer?->name ?? 'N/A',
                    $customer?->phone ?? 'N/A',
                    $customer?->email ?? 'N/A',
                    ucfirst($customer?->type ?? 'Individual'),
                    $orgName,
                    $room?->room_number ?? 'N/A',
                    $room?->roomType?->name ?? 'N/A',
                    $booking->check_in_date ? $booking->check_in_date->format('Y-m-d') : 'N/A',
                    $booking->check_out_date ? $booking->check_out_date->format('Y-m-d') : 'N/A',
                    $booking->nights,
                    $booking->adults,
                    $booking->children,
                    ucfirst(str_replace('_', ' ', $booking->status)),
                    number_format($booking->room_charge, 2, '.', ''),
                ]));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function kitchen(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from)->startOfDay() : today()->startOfDay();
        $to = $request->to ? \Carbon\Carbon::parse($request->to)->endOfDay() : today()->endOfDay();
        $organization_id = $request->organization_id;

        $organizations = Organization::orderBy('name')->get();
        
        $query = KitchenOrder::with(['customer', 'booking.room'])
            ->whereBetween('created_at', [$from, $to])
            ->latest();

        if ($organization_id) {
            $query->whereHas('customer', function ($q) use ($organization_id) {
                $q->where('organization_id', $organization_id);
            });
        }
            
        $orders = $query->get();
        $selected_organization = $organization_id ? Organization::find($organization_id) : null;
            
        return view('reports.kitchen', compact('orders', 'from', 'to', 'organizations', 'organization_id', 'selected_organization'));
    }

    public function bar(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from)->startOfDay() : today()->startOfDay();
        $to = $request->to ? \Carbon\Carbon::parse($request->to)->endOfDay() : today()->endOfDay();
        $organization_id = $request->organization_id;

        $organizations = Organization::orderBy('name')->get();
        
        $query = BarOrder::with(['customer', 'booking.room'])
            ->whereBetween('created_at', [$from, $to])
            ->latest();

        if ($organization_id) {
            $query->whereHas('customer', function ($q) use ($organization_id) {
                $q->where('organization_id', $organization_id);
            });
        }
            
        $orders = $query->get();
        $selected_organization = $organization_id ? Organization::find($organization_id) : null;
            
        return view('reports.bar', compact('orders', 'from', 'to', 'organizations', 'organization_id', 'selected_organization'));
    }

    public function laundry(Request $request)
    {
        $from = $request->from ? \Carbon\Carbon::parse($request->from)->startOfDay() : today()->startOfDay();
        $to = $request->to ? \Carbon\Carbon::parse($request->to)->endOfDay() : today()->endOfDay();
        $organization_id = $request->organization_id;

        $organizations = Organization::orderBy('name')->get();
        
        $query = LaundryOrder::with(['customer', 'booking.room'])
            ->whereBetween('created_at', [$from, $to])
            ->latest();

        if ($organization_id) {
            $query->whereHas('customer', function ($q) use ($organization_id) {
                $q->where('organization_id', $organization_id);
            });
        }
            
        $orders = $query->get();
        $selected_organization = $organization_id ? Organization::find($organization_id) : null;
            
        return view('reports.laundry', compact('orders', 'from', 'to', 'organizations', 'organization_id', 'selected_organization'));
    }
}
