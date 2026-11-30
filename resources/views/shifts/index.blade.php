@extends('layouts.app')

@section('title', 'Staff Shifts & Drawer Log')
@section('page_title', 'Staff Shift Sessions & Drawer Audits')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-1">Shift Sessions & Cashier Drawer Log</h5>
        <p class="text-muted small mb-0">Review front desk shifts, cash reconciliations, and handover notes.</p>
    </div>
    <div class="d-flex gap-2">
        @if($activeShift)
            <a href="{{ route('shifts.current') }}" class="btn btn-primary">
                <i class="fas fa-cash-register me-1"></i> My Active Shift
            </a>
        @else
            <a href="{{ route('shifts.create') }}" class="btn btn-success">
                <i class="fas fa-plus-circle me-1"></i> Start New Shift
            </a>
        @endif
    </div>
</div>

<!-- Filter Form -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('shifts.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Active / Open</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed & Reconciled</option>
                </select>
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted mb-1">Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
            @if(request()->hasAny(['status', 'date']))
                <div class="col-12 col-md-2">
                    <a href="{{ route('shifts.index') }}" class="btn btn-sm btn-link text-muted">Clear</a>
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Shifts Table -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ref #</th>
                        <th>Cashier / Staff</th>
                        <th>Shift Name</th>
                        <th>Opened</th>
                        <th>Closed</th>
                        <th>Float</th>
                        <th>Counted Cash</th>
                        <th>Variance</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($shifts as $shift)
                        <tr>
                            <td>
                                <a href="{{ route('shifts.show', $shift) }}" class="fw-bold text-decoration-none">
                                    #SH-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }}
                                </a>
                            </td>
                            <td>
                                <strong>{{ $shift->user->name }}</strong>
                                <small class="text-muted d-block">{{ $shift->user->department->name ?? 'Front Desk' }}</small>
                            </td>
                            <td>{{ $shift->shift_name }}</td>
                            <td><small>{{ $shift->opened_at->format('M d, H:i') }}</small></td>
                            <td>
                                <small>{{ $shift->closed_at ? $shift->closed_at->format('M d, H:i') : '-' }}</small>
                            </td>
                            <td>GH₵{{ number_format($shift->opening_float, 2) }}</td>
                            <td>
                                @if($shift->actual_cash !== null)
                                    GH₵{{ number_format($shift->actual_cash, 2) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($shift->cash_difference !== null)
                                    @if($shift->cash_difference == 0)
                                        <span class="badge bg-success-subtle text-success">GH₵0.00</span>
                                    @elseif($shift->cash_difference > 0)
                                        <span class="badge bg-info-subtle text-info">+GH₵{{ number_format($shift->cash_difference, 2) }}</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">-GH₵{{ number_format(abs($shift->cash_difference), 2) }}</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $shift->status === 'open' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ ucfirst($shift->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('shifts.show', $shift) }}" class="btn btn-outline-primary" title="View Z-Report">
                                        <i class="fas fa-file-invoice"></i>
                                    </a>
                                    @if($shift->status === 'closed')
                                        <a href="{{ route('shifts.print', $shift) }}" target="_blank" class="btn btn-outline-secondary" title="Print Shift Record">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    @endif
                                    @if($shift->status === 'open' && ($shift->user_id === auth()->id() || auth()->user()->hasRole('admin')))
                                        <a href="{{ route('shifts.current') }}" class="btn btn-outline-success" title="Manage Shift">
                                            <i class="fas fa-cash-register"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                <i class="fas fa-calendar-times fa-2x mb-2 opacity-50"></i>
                                <p class="mb-0">No shift records found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($shifts->hasPages())
        <div class="card-footer bg-white border-top-0 py-3">
            {{ $shifts->links() }}
        </div>
    @endif
</div>
@endsection
