@extends('layouts.app')

@section('title', $is_super_admin ? 'Super Admin Dashboard' : 'Executive Dashboard')
@section('page_title', $is_super_admin ? 'Super Admin Command Center' : 'Executive Dashboard')

@section('content')

    {{-- ═══════════════════════════════════════════
         HEADER — Executive Identity & Quick Actions
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(135deg, #1d2e28 0%, #274238 100%); color: #fff;">
        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge text-dark fw-bold text-uppercase" style="background: #eab308;">
                        {{ $is_super_admin ? 'Super Admin' : 'Management' }}
                    </span>
                    <small class="text-white-50">{{ now()->format('l, M d, Y') }}</small>
                </div>
                <h4 class="mb-1 fw-bold">Gold Plus Hotel — Operations &amp; Revenue Overview</h4>
                <div class="small text-white-50">
                    {{ $open_shifts->count() }} active cashier shift(s) • {{ $total_staff_count }} active staff • {{ $total_customers }} registered guests
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @can('manage-bookings')
                    <a href="{{ route('bookings.create') }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                        <i class="fas fa-plus me-1"></i> New Booking
                    </a>
                @endcan
                @can('view-bills')
                    <a href="{{ route('bills.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-file-invoice-dollar me-1"></i> Bills
                    </a>
                @endcan
                @can('view-reports')
                    <a href="{{ route('reports.daily-sales') }}" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-chart-line me-1"></i> Daily Sales
                    </a>
                @endcan
                @can('approve-item-modifications')
                    <a href="{{ route('approvals.index') }}" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-check-circle me-1"></i> Approvals
                        @if($pending_approvals_count > 0)
                            <span class="badge bg-danger ms-1">{{ $pending_approvals_count }}</span>
                        @endif
                    </a>
                @endcan
                @can('manage-users')
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-user-shield me-1"></i> Users
                    </a>
                @endcan
                @can('view-audit-logs')
                    <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-history me-1"></i> Audit Trail
                    </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 1 — Top Executive KPIs
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-primary text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Occupancy Rate</h6>
                    <h2 class="mb-1 fw-bold">{{ $occupancy_rate }}%</h2>
                    <div class="small text-white-75">{{ $occupied_rooms }} of {{ $total_rooms }} rooms occupied • {{ $available_rooms }} free</div>
                    <i class="fas fa-bed icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-info text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Guest Movement Today</h6>
                    <h2 class="mb-1 fw-bold">{{ $active_guests }} Active</h2>
                    <div class="small text-white-75">{{ $checkins_today }} checked in • {{ $checkouts_today }} out • {{ $arrivals_due_today }} due</div>
                    <i class="fas fa-users icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-success text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Today's Revenue</h6>
                    <h2 class="mb-1 fw-bold">GH₵{{ number_format($total_revenue_today, 2) }}</h2>
                    <div class="small text-white-75">Cash/Payments Collected: GH₵{{ number_format($total_collections_today, 2) }}</div>
                    <i class="fas fa-money-bill-wave icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-dark text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Month-to-Date Revenue</h6>
                    <h2 class="mb-1 fw-bold">GH₵{{ number_format($total_revenue_month, 2) }}</h2>
                    <div class="small text-white-50">This Week: GH₵{{ number_format($total_revenue_week, 2) }}</div>
                    <i class="fas fa-chart-area icon"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 2 — Governance & Attention Alerts
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <a href="{{ auth()->user()->can('approve-item-modifications') ? route('approvals.index') : '#' }}" class="text-decoration-none">
                <div class="card h-100 mb-0 border-start border-4 {{ $pending_approvals_count > 0 ? 'border-warning' : 'border-success' }}">
                    <div class="card-body py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Pending Approvals</div>
                            <h4 class="mb-0 fw-bold text-dark">{{ $pending_approvals_count }}</h4>
                            <small class="text-muted">Menu &amp; bar item changes</small>
                        </div>
                        <i class="fas fa-clipboard-check fa-2x {{ $pending_approvals_count > 0 ? 'text-warning' : 'text-success opacity-50' }}"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ auth()->user()->can('view-bills') ? route('bills.index') : '#' }}" class="text-decoration-none">
                <div class="card h-100 mb-0 border-start border-4 {{ $outstanding_balance > 0 ? 'border-danger' : 'border-success' }}">
                    <div class="card-body py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Receivables Due</div>
                            <h4 class="mb-0 fw-bold {{ $outstanding_balance > 0 ? 'text-danger' : 'text-success' }}">
                                GH₵{{ number_format($outstanding_balance, 2) }}
                            </h4>
                            <small class="text-muted">{{ $unpaid_bills_count }} unpaid/partial bill(s)</small>
                        </div>
                        <i class="fas fa-file-invoice-dollar fa-2x {{ $outstanding_balance > 0 ? 'text-danger opacity-75' : 'text-success opacity-50' }}"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ auth()->user()->can('view-incidents') ? route('incidents.index') : '#' }}" class="text-decoration-none">
                <div class="card h-100 mb-0 border-start border-4 {{ $open_incidents_count > 0 ? 'border-danger' : 'border-success' }}">
                    <div class="card-body py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Open Incidents</div>
                            <h4 class="mb-0 fw-bold text-dark">{{ $open_incidents_count }}</h4>
                            <small class="{{ $emergency_incidents_count > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                {{ $emergency_incidents_count }} high / emergency
                            </small>
                        </div>
                        <i class="fas fa-exclamation-triangle fa-2x {{ $open_incidents_count > 0 ? 'text-danger opacity-75' : 'text-success opacity-50' }}"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="{{ auth()->user()->can('view-bar-items') ? route('bar-items.index') : '#' }}" class="text-decoration-none">
                <div class="card h-100 mb-0 border-start border-4 {{ ($low_stock_bar_count + $low_stock_laundry_count) > 0 ? 'border-warning' : 'border-success' }}">
                    <div class="card-body py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase">Low Stock Alerts</div>
                            <h4 class="mb-0 fw-bold text-dark">{{ $low_stock_bar_count + $low_stock_laundry_count }}</h4>
                            <small class="text-muted">{{ $low_stock_bar_count }} bar • {{ $low_stock_laundry_count }} laundry</small>
                        </div>
                        <i class="fas fa-boxes fa-2x {{ ($low_stock_bar_count + $low_stock_laundry_count) > 0 ? 'text-warning' : 'text-success opacity-50' }}"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 3 — Room Status Distribution
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold"><i class="fas fa-door-open me-2 text-primary"></i> Room Status Matrix ({{ $total_rooms }} Active Rooms)</span>
            @can('view-rooms')
                <a href="{{ route('rooms.index') }}" class="btn btn-xs btn-outline-primary btn-sm py-1 px-2">Manage Rooms</a>
            @endcan
        </div>
        <div class="card-body">
            @php
                $safeTotal = max(1, $total_rooms);
                $segments = [
                    ['label' => 'Available', 'count' => $available_rooms, 'color' => 'bg-success'],
                    ['label' => 'Occupied', 'count' => $occupied_rooms, 'color' => 'bg-primary'],
                    ['label' => 'Reserved', 'count' => $reserved_rooms, 'color' => 'bg-info'],
                    ['label' => 'Dirty', 'count' => $dirty_rooms, 'color' => 'bg-warning'],
                    ['label' => 'Cleaning', 'count' => $cleaning_rooms, 'color' => 'bg-secondary'],
                    ['label' => 'Maintenance', 'count' => $maintenance_rooms, 'color' => 'bg-danger'],
                ];
            @endphp
            <div class="progress mb-3" style="height: 14px;">
                @foreach($segments as $seg)
                    @if($seg['count'] > 0)
                        <div class="progress-bar {{ $seg['color'] }}"
                            style="width: {{ round(($seg['count'] / $safeTotal) * 100, 1) }}%"
                            title="{{ $seg['label'] }}: {{ $seg['count'] }}"></div>
                    @endif
                @endforeach
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($segments as $seg)
                    <span class="badge rounded-pill {{ $seg['color'] }} {{ $seg['color'] === 'bg-warning' ? 'text-dark' : '' }} px-3 py-2">
                        {{ $seg['label'] }}: {{ $seg['count'] }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 4 — Revenue Breakdown (Today / Week / Month) & Active Shifts
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-xl-8">
            <div class="card border-0 shadow-sm h-100 mb-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-bold"><i class="fas fa-coins me-2 text-warning"></i> Department Revenue Breakdown</span>
                    <ul class="nav nav-pills nav-pills-sm card-header-pills" id="revenuePeriodTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active py-1 px-3 small" data-bs-toggle="pill" data-bs-target="#rev-today" type="button">Today</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1 px-3 small" data-bs-toggle="pill" data-bs-target="#rev-week" type="button">This Week</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link py-1 px-3 small" data-bs-toggle="pill" data-bs-target="#rev-month" type="button">This Month</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    @php
                        $periods = [
                            'rev-today' => [
                                'active' => true,
                                'accom' => $accommodation_today, 'kitchen' => $kitchen_today, 'laundry' => $laundry_today,
                                'bar' => $bar_today, 'other' => $other_today, 'paid' => $payments_today, 'total' => $total_revenue_today,
                            ],
                            'rev-week' => [
                                'active' => false,
                                'accom' => $accommodation_week, 'kitchen' => $kitchen_week, 'laundry' => $laundry_week,
                                'bar' => $bar_week, 'other' => $other_week, 'paid' => $payments_week, 'total' => $total_revenue_week,
                            ],
                            'rev-month' => [
                                'active' => false,
                                'accom' => $accommodation_month, 'kitchen' => $kitchen_month, 'laundry' => $laundry_month,
                                'bar' => $bar_month, 'other' => $other_month, 'paid' => $payments_month, 'total' => $total_revenue_month,
                            ],
                        ];
                    @endphp
                    <div class="tab-content">
                        @foreach($periods as $tabId => $p)
                            <div class="tab-pane fade {{ $p['active'] ? 'show active' : '' }}" id="{{ $tabId }}">
                                <div class="row g-2">
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 bg-light text-center h-100">
                                            <div class="text-muted small text-uppercase fw-bold">Accommodation</div>
                                            <div class="fw-bold fs-6 text-primary">GH₵{{ number_format($p['accom'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 bg-light text-center h-100">
                                            <div class="text-muted small text-uppercase fw-bold">Kitchen</div>
                                            <div class="fw-bold fs-6" style="color:#d97706;">GH₵{{ number_format($p['kitchen'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 bg-light text-center h-100">
                                            <div class="text-muted small text-uppercase fw-bold">Laundry</div>
                                            <div class="fw-bold fs-6 text-success">GH₵{{ number_format($p['laundry'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 bg-light text-center h-100">
                                            <div class="text-muted small text-uppercase fw-bold">Bar</div>
                                            <div class="fw-bold fs-6 text-danger">GH₵{{ number_format($p['bar'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 bg-light text-center h-100">
                                            <div class="text-muted small text-uppercase fw-bold">Other Charges</div>
                                            <div class="fw-bold fs-6" style="color:#6366f1;">GH₵{{ number_format($p['other'], 2) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="p-3 rounded-3 text-center h-100" style="background:#1d2e28;">
                                            <div class="small text-uppercase fw-bold" style="color:#eab308;">Total / Collected</div>
                                            <div class="fw-bold text-white">GH₵{{ number_format($p['total'], 2) }}</div>
                                            <div class="small text-white-50">Paid: GH₵{{ number_format($p['paid'], 2) }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                        <span class="fw-bold text-muted text-uppercase">Today's Collections by Method:</span>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge bg-light text-dark border">Cash: GH₵{{ number_format($payment_methods_today['cash'], 2) }}</span>
                            <span class="badge bg-light text-dark border">Mobile Money: GH₵{{ number_format($payment_methods_today['mobile_money'], 2) }}</span>
                            <span class="badge bg-light text-dark border">Card: GH₵{{ number_format($payment_methods_today['card'], 2) }}</span>
                            <span class="badge bg-light text-dark border">Bank: GH₵{{ number_format($payment_methods_today['bank_transfer'], 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Active Cashier Shifts --}}
        <div class="col-12 col-xl-4">
            <div class="card border-0 shadow-sm h-100 mb-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-cash-register me-2 text-success"></i> Active Cashier Shifts</span>
                    @can('view-bills')
                        <a href="{{ route('shifts.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2">All Shifts</a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($open_shifts as $shift)
                            <div class="list-group-item py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>{{ $shift->user->name ?? 'Staff' }}</strong>
                                    <span class="badge bg-success">Open</span>
                                </div>
                                <div class="small text-muted">{{ $shift->shift_name }} • Opened {{ $shift->opened_at->format('h:i A') }}</div>
                                <div class="small mt-1">
                                    Float: <strong>GH₵{{ number_format($shift->opening_float, 2) }}</strong> •
                                    Expected Drawer: <strong class="text-success">GH₵{{ number_format($shift->calculateExpectedCash(), 2) }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-muted small">
                                <i class="fas fa-moon fa-2x mb-2 opacity-25"></i><br>
                                No cashier shifts currently open.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 5 — Live Department Operations Pulse
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="card h-100 mb-0">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-bold text-uppercase">Kitchen Queue</div>
                        <h4 class="mb-0 fw-bold">{{ $pending_kitchen_orders }}</h4>
                        <small class="text-muted">pending / preparing</small>
                    </div>
                    @can('view-kitchen-orders')
                        <a href="{{ route('kitchen.index') }}" class="btn btn-sm btn-outline-warning"><i class="fas fa-utensils"></i></a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 mb-0">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-bold text-uppercase">Bar Queue</div>
                        <h4 class="mb-0 fw-bold">{{ $pending_bar_orders }}</h4>
                        <small class="text-muted">pending drink orders</small>
                    </div>
                    @can('view-bar-orders')
                        <a href="{{ route('bar.index') }}" class="btn btn-sm btn-outline-danger"><i class="fas fa-glass-martini-alt"></i></a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 mb-0">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-bold text-uppercase">Laundry Queue</div>
                        <h4 class="mb-0 fw-bold">{{ $pending_laundry_orders }}</h4>
                        <small class="text-muted">{{ $pending_linen_requests }} linen request(s)</small>
                    </div>
                    @can('view-laundry-orders')
                        <a href="{{ route('laundry.index') }}" class="btn btn-sm btn-outline-success"><i class="fas fa-tshirt"></i></a>
                    @endcan
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100 mb-0">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted fw-bold text-uppercase">Housekeeping</div>
                        <h4 class="mb-0 fw-bold">{{ $pending_housekeeping_tasks }}</h4>
                        <small class="text-muted">{{ $dirty_rooms }} dirty room(s)</small>
                    </div>
                    @can('update-room-status')
                        <a href="{{ route('housekeeping.index') }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-broom"></i></a>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 6 — Charts: Today Mix + 7-day Trend
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-4">
            <div class="card h-100 mb-0">
                <div class="card-header">
                    <span class="fw-bold"><i class="fas fa-chart-pie me-2 text-primary"></i> Today's Revenue Mix</span>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height: 270px; width: 100%;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-8">
            <div class="card h-100 mb-0">
                <div class="card-header">
                    <span class="fw-bold"><i class="fas fa-chart-bar me-2 text-primary"></i> Daily Revenue — Last 7 Days</span>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height: 270px; width: 100%;">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 7 — Recent Bookings & Recent Audit Activity
    ═══════════════════════════════════════════ --}}
    <div class="row g-3">
        <div class="{{ $recent_audits->isNotEmpty() ? 'col-12 col-lg-7' : 'col-12' }}">
            <div class="card h-100 mb-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-clock me-2 text-primary"></i> Recent Bookings</span>
                    @can('view-bookings')
                        <a href="{{ route('bookings.index') }}" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_bookings as $booking)
                            <a href="{{ route('bookings.show', $booking) }}" class="list-group-item list-group-item-action py-3">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1 fw-semibold">{{ $booking->customer->name }}</h6>
                                    <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Room {{ $booking->room->room_number }} ({{ $booking->room->roomType->name }})</small>
                                    <span class="badge bg-{{ $booking->status == 'checked_in' ? 'success' : ($booking->status == 'reserved' ? 'primary' : 'secondary') }}">
                                        {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-muted">No recent bookings</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        @if($recent_audits->isNotEmpty())
            <div class="col-12 col-lg-5">
                <div class="card h-100 mb-0">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="fas fa-shield-alt me-2 text-dark"></i> Recent System Activity</span>
                        <a href="{{ route('audit-logs.index') }}" class="btn btn-sm btn-outline-dark py-0 px-2">Full Log</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @foreach($recent_audits as $log)
                                <div class="list-group-item py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="small fw-semibold">{{ $log->user->name ?? 'System' }}</span>
                                        <small class="text-muted">{{ $log->created_at->diffForHumans() }}</small>
                                    </div>
                                    <div class="small text-muted">
                                        <span class="badge bg-light text-dark border text-uppercase">{{ $log->event }}</span>
                                        {{ class_basename($log->auditable_type ?? '') }} #{{ $log->auditable_id }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const pieCtx = document.getElementById('revenueChart').getContext('2d');
        const chartData = @json($chart_data ?? []);

        let displayData = chartData.values;
        let displayColors = chartData.colors;
        let displayLabels = chartData.labels;

        if (!displayData || displayData.reduce((a, b) => a + Number(b), 0) === 0) {
            displayData = [1];
            displayColors = ['#e2e8f0'];
            displayLabels = ['No Revenue Today'];
        }

        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: displayLabels,
                datasets: [{
                    data: displayData,
                    backgroundColor: displayColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { padding: 14 } },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                let label = context.label || '';
                                if (label !== 'No Revenue Today') {
                                    label += ': ' + new Intl.NumberFormat('en-GH', {
                                        style: 'currency', currency: 'GHS'
                                    }).format(context.parsed);
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });

        const barCtx = document.getElementById('weeklyChart').getContext('2d');
        const weekData = @json($weekly_chart_data ?? ['labels' => [], 'values' => []]);

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: weekData.labels,
                datasets: [{
                    label: 'Revenue (GH₵)',
                    data: weekData.values,
                    backgroundColor: 'rgba(29, 46, 40, 0.85)',
                    borderColor: '#eab308',
                    borderWidth: 1,
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' GH₵' + new Intl.NumberFormat('en-GH').format(context.parsed.y);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (val) {
                                return 'GH₵' + new Intl.NumberFormat('en-GH').format(val);
                            }
                        },
                        grid: { color: 'rgba(0,0,0,0.04)' }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
@endpush
