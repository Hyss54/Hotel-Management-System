@extends('layouts.app')

@section('title', 'Front Desk Portal')
@section('page_title', 'Front Desk Command Center')

@section('content')
    <!-- Shift & Cashier Session Notification / Widget -->
    <div class="row g-3 mb-3">
        <div class="col-12">
            @if($activeShift)
                <div class="card border-0 shadow-sm bg-light-subtle border-start border-4 border-success">
                    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-success text-white p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-cash-register fa-lg"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success text-uppercase">Shift Active</span>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $activeShift->shift_name }}</h6>
                                </div>
                                <small class="text-muted">
                                    Opened at {{ $activeShift->opened_at->format('h:i A') }} • Initial Float: <strong>GH₵{{ number_format($activeShift->opening_float, 2) }}</strong> • Current Drawer: <strong class="text-success">GH₵{{ number_format($userShiftDrawerCash, 2) }}</strong>
                                </small>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('shifts.current') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-wallet me-1"></i> Cash Drawer & End Shift
                            </a>
                            <a href="{{ route('shifts.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-history me-1"></i> Shift History
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm bg-warning-subtle border-start border-4 border-warning">
                    <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-warning text-dark p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-exclamation-circle fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">No Shift Register Open</h6>
                                <small class="text-muted">Start your shift session to track cash float, payments received, and generate end-of-shift Z-Reports.</small>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('shifts.create') }}" class="btn btn-sm btn-dark">
                                <i class="fas fa-play-circle me-1"></i> Start Shift Register
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if(isset($lastHandover) && $lastHandover->handover_notes)
        <div class="alert alert-info border-0 shadow-sm mb-4 d-flex align-items-start">
            <i class="fas fa-clipboard-check fa-lg text-info me-3 mt-1"></i>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <strong class="text-dark small text-uppercase">Previous Shift Handover Note ({{ $lastHandover->user->name }} - {{ $lastHandover->closed_at->format('M d, h:i A') }}):</strong>
                </div>
                <p class="mb-0 mt-1 small text-dark">{{ $lastHandover->handover_notes }}</p>
            </div>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <!-- Quick Overview Stats -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-primary text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold text-white-50">Available Rooms</h6>
                    <h2 class="mb-0 fw-bold">{{ $availableRooms }}</h2>
                    <i class="fas fa-door-open icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-success text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold text-white-50">Occupied Rooms</h6>
                    <h2 class="mb-0 fw-bold">{{ $occupiedRooms }}</h2>
                    <i class="fas fa-user-check icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-warning text-dark h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold text-dark-50">Reserved Rooms</h6>
                    <h2 class="mb-0 fw-bold">{{ $reservedRooms->count() }}</h2>
                    <i class="fas fa-users icon"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-danger text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase small fw-bold text-white-50">Maintenance</h6>
                    <h2 class="mb-0 fw-bold">{{ $maintenanceRooms }}</h2>
                    <i class="fas fa-tools icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <!-- Today's Revenue Breakdown -->
        <div class="col-12">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-chart-pie me-2 text-primary"></i> Today's Revenue Breakdown (Total: GH₵{{ number_format($total_revenue_today, 2) }})</h6>
                </div>
                <div class="card-body d-flex justify-content-center align-items-center">
                    <div style="position: relative; height: 300px; width: 100%;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <!-- Reserved Rooms Management -->
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Reserved Rooms Management</h6>
                    <div class="input-group input-group-sm" style="max-width: 260px; min-width: 180px;">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="guestSearch" class="form-control bg-light border-start-0"
                            placeholder="Search Guest or Room...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="guestTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Room</th>
                                    <th>Guest Name</th>
                                    <th>Check-in</th>
                                    <th>Quick Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservedRooms as $booking)
                                    <tr>
                                        <td><span class="badge bg-light text-dark border">Room {{ $booking->room->room_number }}</span></td>
                                        <td>
                                            <strong>{{ $booking->customer->name }}</strong><br>
                                            <small class="text-muted">{{ $booking->customer->phone }}</small>
                                        </td>
                                        <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('bookings.show', $booking) }}" class="btn btn-outline-primary"
                                                    title="Manage Booking">
                                                    <i class="fas fa-calendar-check"></i>
                                                </a>
                                                @can('manage-incidents')
                                                <a href="{{ route('incidents.create', ['customer_id' => $booking->customer_id, 'room_id' => $booking->room_id, 'booking_id' => $booking->id]) }}"
                                                    class="btn btn-outline-danger" title="Report Incident">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </a>
                                                @endcan
                                                <a href="{{ route('kitchen.create', ['booking_id' => $booking->id]) }}"
                                                    class="btn btn-outline-success" title="Add Kitchen Order">
                                                    <i class="fas fa-utensils"></i>
                                                </a>
                                                <a href="{{ route('bar.create', ['booking_id' => $booking->id]) }}"
                                                    class="btn btn-outline-info" title="Add Bar Order">
                                                    <i class="fas fa-glass-martini-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-user-slash fa-3x mb-3 opacity-25"></i><br>
                                            No guests currently reserved.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Incidents -->
        <div class="col-12 col-lg-4">
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">Recent Incidents</h6>
                    @can('manage-incidents')
                    <a href="{{ route('incidents.create') }}" class="btn btn-link text-white p-0">
                        <i class="fas fa-plus-circle"></i>
                    </a>
                    @endcan
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentIncidents as $incident)
                            <div
                                class="list-group-item border-start border-4 border-{{ $incident->severity == 'emergency' ? 'danger' : ($incident->severity == 'high' ? 'warning' : 'info') }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1 fw-bold">{{ $incident->title }}</h6>
                                    <small class="text-muted">{{ $incident->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1 small text-truncate">{{ $incident->description }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <span
                                        class="badge rounded-pill bg-{{ $incident->status == 'open' ? 'danger' : 'success' }} small">
                                        {{ ucfirst($incident->status) }}
                                    </span>
                                    <small class="text-muted">Room {{ $incident->room->room_number ?? 'N/A' }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-muted">
                                <i class="fas fa-check-circle fa-2x mb-2 text-success opacity-25"></i><br>
                                All quiet. No recent incidents.
                            </div>
                        @endforelse
                    </div>
                </div>
                @if($recentIncidents->count() > 0)
                    <div class="card-footer bg-white text-center">
                        <a href="{{ route('incidents.index') }}" class="small text-decoration-none">View All Incidents</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.getElementById('guestSearch').addEventListener('keyup', function () {
            let filter = this.value.toUpperCase();
            let trs = document.getElementById('guestTable').getElementsByTagName('tr');

            for (let i = 1; i < trs.length; i++) {
                let text = trs[i].textContent.toUpperCase();
                trs[i].style.display = text.indexOf(filter) > -1 ? '' : 'none';
            }
        });
    </script>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartCanvas = document.getElementById('revenueChart');
            if (chartCanvas) {
                const ctx = chartCanvas.getContext('2d');
                const chartData = {!! json_encode($chart_data ?? []) !!};

                // If there's no data (or all values are 0), show a dummy slice to prevent empty chart
                let displayData = chartData.values;
                let displayColors = chartData.colors;
                let displayLabels = chartData.labels;

                if (!displayData || displayData.reduce((a, b) => a + Number(b), 0) === 0) {
                    displayData = [1];
                    displayColors = ['#e2e8f0'];
                    displayLabels = ['No Revenue Today'];
                }

                new Chart(ctx, {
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
                            legend: {
                                position: 'right',
                                labels: {
                                    padding: 20
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        let label = context.label || '';
                                        if (label !== 'No Revenue Today') {
                                            if (label) {
                                                label += ': ';
                                            }
                                            if (context.parsed !== null) {
                                                label += new Intl.NumberFormat('en-GH', { style: 'currency', currency: 'GHS' }).format(context.parsed);
                                            }
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush