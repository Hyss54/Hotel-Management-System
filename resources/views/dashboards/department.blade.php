@extends('layouts.app')

@section('title', $config['title'])
@section('page_title', $config['title'])

@section('content')

    {{-- ═══════════════════════════════════════════
         HEADER — Department Identity & Quick Actions
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(135deg, #1d2e28 0%, #274238 100%); color: #fff;">
        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-{{ $config['color'] }} {{ $config['color'] === 'warning' ? 'text-dark' : '' }} text-uppercase fw-bold">
                        <i class="fas {{ $config['icon'] }} me-1"></i> {{ $config['badge'] }}
                    </span>
                    <small class="text-white-50">{{ now()->format('l, M d, Y') }}</small>
                </div>
                <h4 class="mb-1 fw-bold">{{ $config['title'] }}</h4>
                <div class="small text-white-50">{{ $config['subtitle'] }}</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route($config['create_route']) }}" class="btn btn-sm btn-warning text-dark fw-semibold">
                    <i class="fas fa-plus me-1"></i> New Order
                </a>
                <a href="{{ route($config['index_route']) }}" class="btn btn-sm btn-outline-light">
                    <i class="fas fa-list me-1"></i> All Orders
                </a>
                <a href="{{ route($config['secondary_route']) }}" class="btn btn-sm btn-outline-light">
                    <i class="fas {{ $config['secondary_icon'] }} me-1"></i> {{ $config['secondary_label'] }}
                </a>
                @can('view-department-reports')
                    <a href="{{ route($config['report_route']) }}" class="btn btn-sm btn-outline-light">
                        <i class="fas fa-chart-bar me-1"></i> Report
                    </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 1 — Focused Department KPIs
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-warning text-dark h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-dark-50 small fw-bold">Pending Orders</h6>
                    <h2 class="mb-0 fw-bold">{{ $pending_count }}</h2>
                    <small class="text-dark-50">Awaiting processing</small>
                    <i class="fas fa-hourglass-half icon"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            @if($department === 'bar')
                @php $lowCount = isset($low_stock_items) ? $low_stock_items->count() : 0; @endphp
                <div class="card stat-card {{ $lowCount > 0 ? 'bg-danger text-white' : 'bg-info text-white' }} h-100 mb-0">
                    <div class="card-body">
                        <h6 class="text-uppercase text-white-50 small fw-bold">Low Stock Alerts</h6>
                        <h2 class="mb-0 fw-bold">{{ $lowCount }}</h2>
                        <small class="text-white-75">Items at &le; 5 units</small>
                        <i class="fas fa-exclamation-triangle icon"></i>
                    </div>
                </div>
            @else
                <div class="card stat-card bg-info text-white h-100 mb-0">
                    <div class="card-body">
                        <h6 class="text-uppercase text-white-50 small fw-bold">
                            {{ $department === 'kitchen' ? 'Preparing Now' : 'In Progress / Ready' }}
                        </h6>
                        <h2 class="mb-0 fw-bold">{{ $in_progress_count }}</h2>
                        <small class="text-white-75">Active in workflow</small>
                        <i class="fas fa-sync-alt icon"></i>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-success text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Completed Today</h6>
                    <h2 class="mb-0 fw-bold">{{ $completed_today_count }}</h2>
                    <small class="text-white-75">{{ $department === 'laundry' ? 'Delivered today' : 'Served today' }}</small>
                    <i class="fas fa-check-circle icon"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card stat-card bg-dark text-white h-100 mb-0">
                <div class="card-body">
                    <h6 class="text-uppercase text-white-50 small fw-bold">Department Sales Today</h6>
                    <h2 class="mb-0 fw-bold">GH₵{{ number_format($revenue_today, 2) }}</h2>
                    <small class="text-white-50">This Week: GH₵{{ number_format($revenue_week, 2) }}</small>
                    <i class="fas fa-coins icon"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 2 — Live Active Orders Queue + Department Alerts
    ═══════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100 mb-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold"><i class="fas fa-tasks me-2 text-primary"></i> Active Orders Queue</span>
                    <a href="{{ route($config['index_route']) }}" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Guest / Room</th>
                                    <th>Items</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($active_orders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                            <div class="small text-muted">{{ $order->created_at->diffForHumans() }}</div>
                                        </td>
                                        <td>
                                            <strong>{{ $order->customer->name ?? 'Guest' }}</strong>
                                            <div class="small text-muted">
                                                {{ $order->booking && $order->booking->room ? 'Room ' . $order->booking->room->room_number : 'Walk-in' }}
                                            </div>
                                        </td>
                                        <td class="small">
                                            {{ $order->items->take(2)->map(fn($i) => $i->quantity . 'x ' . $i->item_name)->implode(', ') ?: ($order->notes ?? '—') }}
                                            @if($order->items->count() > 2)
                                                <span class="text-muted">+{{ $order->items->count() - 2 }} more</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route($config['update_route'], $order) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 130px;">
                                                    @foreach($config['status_options'] as $val => $label)
                                                        <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>
                                        <td class="fw-semibold">GH₵{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <a href="{{ route($config['show_route'], $order) }}" class="btn btn-sm btn-outline-info">Open</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="fas fa-check-circle fa-2x text-success opacity-50 mb-2"></i><br>
                                            No pending orders right now. All caught up!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Department Sidebar Panel: Alerts / Requests / Completed --}}
        <div class="col-12 col-lg-4">
            @if($department === 'bar')
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="fas fa-exclamation-triangle me-2 text-danger"></i> Stock &amp; Expiry Alerts</span>
                        <a href="{{ route('bar-items.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2">Inventory</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($low_stock_items ?? [] as $item)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                                    <span class="small fw-semibold">{{ $item->name }}</span>
                                    <span class="badge bg-{{ $item->stock_quantity <= 0 ? 'danger' : 'warning text-dark' }}">{{ $item->stock_quantity }} left</span>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">All bar stock levels are healthy.</div>
                            @endforelse
                            @foreach($expiring_items ?? [] as $expItem)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-2 bg-danger-subtle">
                                    <span class="small fw-semibold">{{ $expItem->name }}</span>
                                    <span class="badge bg-danger">Exp: {{ $expItem->expiry_date->format('M d') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @elseif($department === 'laundry')
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="fas fa-bell me-2 text-warning"></i> Housekeeping Linen Requests</span>
                        <a href="{{ route('laundry-items.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2">Inventory</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($pending_linen_requests ?? [] as $req)
                                <div class="list-group-item py-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <strong class="small">{{ $req->item->name ?? 'Linen Item' }}</strong>
                                        <span class="badge bg-primary">Qty: {{ $req->quantity }}</span>
                                    </div>
                                    <div class="small text-muted">Requested by {{ $req->creator->name ?? 'Staff' }} • {{ $req->created_at->diffForHumans() }}</div>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small">No pending linen requests.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @elseif($department === 'kitchen')
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold"><i class="fas fa-book-open me-2 text-warning"></i> Menu Snapshot</span>
                        <a href="{{ route('food-menu.index') }}" class="btn btn-sm btn-outline-secondary py-0 px-2">Open Menu</a>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Active Menu Items</span>
                            <strong>{{ $active_menu_count ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Categories</span>
                            <strong>{{ $menu_categories_count ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Recently Completed --}}
            <div class="card border-0 shadow-sm mb-0">
                <div class="card-header bg-white">
                    <span class="fw-bold"><i class="fas fa-check-double me-2 text-success"></i> Recently Completed</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recent_completed as $done)
                            <a href="{{ route($config['show_route'], $done) }}" class="list-group-item list-group-item-action py-2">
                                <div class="d-flex justify-content-between">
                                    <strong class="small">{{ $done->order_number }}</strong>
                                    <span class="small text-success fw-semibold">GH₵{{ number_format($done->total_amount, 2) }}</span>
                                </div>
                                <div class="small text-muted">
                                    {{ $done->customer->name ?? 'Guest' }} • {{ $done->updated_at->diffForHumans() }}
                                </div>
                            </a>
                        @empty
                            <div class="p-3 text-center text-muted small">No completed orders yet today.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════
         ROW 3 — Department 7-Day Revenue Chart
    ═══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <span class="fw-bold"><i class="fas fa-chart-bar me-2 text-primary"></i> {{ $config['badge'] }} — Last 7 Days Sales</span>
        </div>
        <div class="card-body">
            <div style="position: relative; height: 240px; width: 100%;">
                <canvas id="deptWeeklyChart"></canvas>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const barCtx = document.getElementById('deptWeeklyChart').getContext('2d');
        const weekData = @json($weekly_chart_data ?? ['labels' => [], 'values' => []]);

        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: weekData.labels,
                datasets: [{
                    label: 'Sales (GH₵)',
                    data: weekData.values,
                    backgroundColor: 'rgba(29, 46, 40, 0.85)',
                    borderColor: '#eab308',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function (val) {
                                return 'GH₵' + new Intl.NumberFormat('en-GH').format(val);
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
@endpush
