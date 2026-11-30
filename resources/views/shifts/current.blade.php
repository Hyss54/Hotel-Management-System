@extends('layouts.app')

@section('title', 'Active Shift')
@section('page_title', 'My Active Shift & Drawer')

@section('content')
<div class="row g-3 mb-4">
    <!-- Active Shift Status Card -->
    <div class="col-12 col-md-4">
        <div class="card shadow-sm border-0 bg-primary text-white h-100">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-white text-primary fw-bold text-uppercase">Active Session</span>
                        <small class="opacity-75">Opened {{ $shift->opened_at->diffForHumans() }}</small>
                    </div>
                    <h4 class="fw-bold mb-1">{{ $shift->shift_name }}</h4>
                    <p class="small text-white-50 mb-3">Operator: {{ $shift->user->name }} ({{ $shift->opened_at->format('M d, H:i') }})</p>
                </div>
                <div>
                    <div class="d-flex justify-content-between border-top border-white-50 pt-2 mb-1">
                        <span class="small">Opening Float:</span>
                        <span class="fw-bold">GH₵{{ number_format($shift->opening_float, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-top border-white-50 pt-2">
                        <span class="small">Current Drawer Cash:</span>
                        <span class="fw-bold fs-5 text-warning">GH₵{{ number_format($expectedCash, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue / Collections Breakdown -->
    <div class="col-12 col-md-8">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <h6 class="text-muted small text-uppercase mb-1">Cash In</h6>
                        <h4 class="fw-bold text-success mb-0">GH₵{{ number_format($breakdown['cash'], 2) }}</h4>
                        <small class="text-muted"><i class="fas fa-money-bill-wave me-1"></i> Cash Payments</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <h6 class="text-muted small text-uppercase mb-1">Mobile Money</h6>
                        <h4 class="fw-bold text-info mb-0">GH₵{{ number_format($breakdown['mobile_money'], 2) }}</h4>
                        <small class="text-muted"><i class="fas fa-mobile-alt me-1"></i> MoMo / Transfers</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <h6 class="text-muted small text-uppercase mb-1">Credit/Debit Card</h6>
                        <h4 class="fw-bold text-primary mb-0">GH₵{{ number_format($breakdown['card'], 2) }}</h4>
                        <small class="text-muted"><i class="fas fa-credit-card me-1"></i> POS Terminals</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card stat-card shadow-sm border-0 h-100">
                    <div class="card-body p-3">
                        <h6 class="text-muted small text-uppercase mb-1">Total Shift Intake</h6>
                        <h4 class="fw-bold text-dark mb-0">GH₵{{ number_format($shift->total_collected, 2) }}</h4>
                        <small class="text-muted"><i class="fas fa-receipt me-1"></i> {{ $shift->payments->count() }} Payments</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Transactions Processed This Shift -->
    <div class="col-12 col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-list-check me-2 text-primary"></i> Transactions Recorded in this Shift</h6>
                <span class="badge bg-light text-dark border">{{ $shift->payments->count() }} records</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ref #</th>
                                <th>Guest / Bill</th>
                                <th>Method</th>
                                <th>Time</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shift->payments as $payment)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $payment->reference }}</span>
                                    </td>
                                    <td>
                                        @if($payment->bill)
                                            <a href="{{ route('bills.show', $payment->bill) }}" class="fw-bold text-decoration-none text-dark">
                                                {{ $payment->bill->customer?->name ?? 'Guest' }}
                                            </a>
                                            @if($payment->bill->booking && $payment->bill->booking->room)
                                                <small class="text-muted d-block">Room {{ $payment->bill->booking->room->room_number }}</small>
                                            @endif
                                        @else
                                            <span class="text-muted">Unlinked Bill</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border text-capitalize">
                                            {{ str_replace('_', ' ', $payment->method) }}
                                        </span>
                                    </td>
                                    <td><small class="text-muted">{{ $payment->paid_at->format('H:i:s') }}</small></td>
                                    <td class="text-end fw-bold text-dark">GH₵{{ number_format($payment->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                                        <p class="mb-0">No payments processed yet during this active shift session.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Shift Handover & Blind Cash Reconciliation Form -->
    <div class="col-12 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-danger"><i class="fas fa-lock me-2"></i> End Shift & Blind Drop Reconciliation</h6>
            </div>
            <div class="card-body p-4">
                <p class="small text-muted mb-3">
                    Perform physical drawer count and enter the actual physical cash amount below. Leave clear handover notes for the incoming personnel.
                </p>

                <form action="{{ route('shifts.close', $shift) }}" method="POST" data-confirm="Are you sure you want to reconcile and close this shift?" data-confirm-title="Reconcile & Close Shift" data-confirm-btn="Yes, Close Shift">
                    @csrf

                    <div class="mb-3">
                        <label for="actual_cash" class="form-label fw-semibold">Counted Physical Cash (GH₵) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">GH₵</span>
                            <input type="number" step="0.01" min="0" name="actual_cash" id="actual_cash" 
                                class="form-control @error('actual_cash') is-invalid @enderror" 
                                placeholder="0.00" required>
                        </div>
                        <small class="text-muted">Total physical cash banknotes and coins counted in drawer.</small>
                        @error('actual_cash')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="handover_notes" class="form-label fw-semibold">Handover Notes for Next Shift</label>
                        <textarea name="handover_notes" id="handover_notes" rows="4" 
                            class="form-control @error('handover_notes') is-invalid @enderror" 
                            placeholder="e.g. Room 204 requested wake-up call at 6 AM; Room 108 will pay laundry upon checkout..."></textarea>
                        <small class="text-muted">Will be visible to incoming shift staff on their dashboard.</small>
                        @error('handover_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-danger py-2 fw-semibold">
                            <i class="fas fa-file-invoice-dollar me-2"></i> Close Shift & Generate Z-Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
