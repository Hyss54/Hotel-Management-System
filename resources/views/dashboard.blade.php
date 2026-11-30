@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

    {{-- ═══════════════════════════════════════════
         ROW 1 — Room & Guest Overview Stats
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-primary text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Total Rooms</h6>
                    <h2 class="mb-0 fw-bold">{{ $total_rooms }}</h2>
                    <i class="fas fa-bed icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-success text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Available</h6>
                    <h2 class="mb-0 fw-bold">{{ $available_rooms }}</h2>
                    <i class="fas fa-check-circle icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-danger text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Occupied</h6>
                    <h2 class="mb-0 fw-bold">{{ $occupied_rooms }}</h2>
                    <i class="fas fa-door-closed icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-warning text-dark h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-dark-50 small fw-bold">Active Guests</h6>
                    <h2 class="mb-0 fw-bold">{{ $active_guests }}</h2>
                    <i class="fas fa-users icon"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 2 — Today's Financial Stats
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-info text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Check-ins Today</h6>
                    <h2 class="mb-0 fw-bold">{{ $checkins_today }}</h2>
                    <i class="fas fa-sign-in-alt icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-secondary text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Check-outs Today</h6>
                    <h2 class="mb-0 fw-bold">{{ $checkouts_today }}</h2>
                    <i class="fas fa-sign-out-alt icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-success text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Today's Collection</h6>
                    <h2 class="mb-0 fw-bold">GH₵{{ number_format($total_collections_today, 2) }}</h2>
                    <i class="fas fa-hand-holding-usd icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-dark text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Today's Revenue</h6>
                    <h2 class="mb-0 fw-bold">GH₵{{ number_format($total_revenue_today, 2) }}</h2>
                    <i class="fas fa-money-bill-wave icon"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 3 — Daily Revenue Breakdown
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">
                <i class="fas fa-calendar-day me-2 text-success"></i>
                Today's Revenue Breakdown
                <small class="text-muted fw-normal ms-2">({{ now()->format('l, M d, Y') }})</small>
            </span>
            <span class="badge bg-success fs-6 px-3">GH₵{{ number_format($total_revenue_today, 2) }} total</span>
        </div>
        <div class="card-body pb-2">
            <div class="row g-3">
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Accommodation</div>
                        <div class="fw-bold fs-6 text-primary">GH₵{{ number_format($accommodation_today, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Kitchen</div>
                        <div class="fw-bold fs-6" style="color:#d97706;">GH₵{{ number_format($kitchen_today, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Laundry</div>
                        <div class="fw-bold fs-6 text-success">GH₵{{ number_format($laundry_today, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Bar</div>
                        <div class="fw-bold fs-6 text-danger">GH₵{{ number_format($bar_today, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Other</div>
                        <div class="fw-bold fs-6" style="color:#6366f1;">GH₵{{ number_format($other_today, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 h-100" style="background:#1d2e28;">
                        <div class="small text-uppercase fw-bold mb-1" style="font-size:0.72rem; color:#eab308;">Cash Collected</div>
                        <div class="fw-bold fs-6 text-white">GH₵{{ number_format($payments_today, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 4 — Weekly Revenue Breakdown
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">
                <i class="fas fa-calendar-week me-2 text-primary"></i>
                This Week's Revenue Breakdown
                <small class="text-muted fw-normal ms-2">({{ now()->startOfWeek()->format('M d') }} – {{ now()->format('M d, Y') }})</small>
            </span>
            <span class="badge bg-primary fs-6 px-3">GH₵{{ number_format($total_revenue_week, 2) }} total</span>
        </div>
        <div class="card-body pb-2">
            <div class="row g-3">
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Accommodation</div>
                        <div class="fw-bold fs-6 text-primary">GH₵{{ number_format($accommodation_week, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Kitchen</div>
                        <div class="fw-bold fs-6" style="color:#d97706;">GH₵{{ number_format($kitchen_week, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Laundry</div>
                        <div class="fw-bold fs-6 text-success">GH₵{{ number_format($laundry_week, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Bar</div>
                        <div class="fw-bold fs-6 text-danger">GH₵{{ number_format($bar_week, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 bg-light h-100">
                        <div class="text-muted small text-uppercase fw-bold mb-1" style="font-size:0.72rem;">Other</div>
                        <div class="fw-bold fs-6" style="color:#6366f1;">GH₵{{ number_format($other_week, 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-4 col-lg-2">
                    <div class="text-center p-3 rounded-3 h-100" style="background:#1d2e28;">
                        <div class="small text-uppercase fw-bold mb-1" style="font-size:0.72rem; color:#eab308;">Cash Collected</div>
                        <div class="fw-bold fs-6 text-white">GH₵{{ number_format($payments_week, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 5 — Charts: Today Pie + 7-day Bar
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        {{-- Today's Revenue Pie --}}
        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-chart-pie me-2 text-primary"></i> Today's Revenue</span>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- 7-Day Bar Chart --}}
        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-chart-bar me-2 text-primary"></i> Daily Revenue — Last 7 Days</span>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="weeklyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 6 — Recent Bookings
    ═══════════════════════════════════════════ --}}
    <div class="row g-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <span class="fw-bold"><i class="fas fa-clock me-2 text-primary"></i> Recent Bookings</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_bookings as $booking)
                            <a href="{{ route('bookings.show', $booking) }}"
                                class="list-group-item list-group-item-action py-3">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $booking->customer->name }}</h6>
                                    <small class="text-muted">{{ $booking->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 small">Room {{ $booking->room->room_number }}
                                    ({{ $booking->room->roomType->name }})</p>
                                <small
                                    class="badge bg-{{ $booking->status == 'checked_in' ? 'success' : ($booking->status == 'reserved' ? 'primary' : 'secondary') }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </small>
                            </a>
                        @empty
                            <div class="p-4 text-center text-muted">No recent bookings</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ── Today Pie Chart ──────────────────────────────────────────────
        const pieCtx = document.getElementById('revenueChart').getContext('2d');
        const chartData = {!! json_encode($chart_data ?? []) !!};

        let displayData   = chartData.values;
        let displayColors = chartData.colors;
        let displayLabels = chartData.labels;

        if (!displayData || displayData.reduce((a, b) => a + Number(b), 0) === 0) {
            displayData   = [1];
            displayColors = ['#e2e8f0'];
            displayLabels = ['No Revenue Today'];
        }

        new Chart(pieCtx, {
            type: 'pie',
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
                    legend: { position: 'right', labels: { padding: 16 } },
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

        // ── Weekly Bar Chart ─────────────────────────────────────────────
        const barCtx  = document.getElementById('weeklyChart').getContext('2d');
        const weekData = {!! json_encode($weekly_chart_data ?? ['labels'=>[],'values'=>[]]) !!};

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: weekData.labels,
                datasets: [{
                    label: 'Revenue (GH₵)',
                    data: weekData.values,
                    backgroundColor: 'rgba(29, 46, 40, 0.8)',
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
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>
@endpush