@extends('layouts.app')

@section('title', 'Shift Z-Report #' . $shift->id)
@section('page_title', 'Shift Settlement & Z-Report')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-9">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center d-print-none">
                <a href="{{ route('shifts.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Shifts
                </a>
                <div class="btn-group btn-group-sm">
                    <a href="{{ route('shifts.print', $shift) }}" target="_blank" class="btn btn-outline-primary">
                        <i class="fas fa-print me-1"></i> Print Shift Record
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-secondary">
                        <i class="fas fa-file-alt me-1"></i> Quick Print
                    </button>
                </div>
            </div>
            <div class="card-body p-4 p-md-5">
                <!-- Header -->
                <div class="text-center border-bottom pb-4 mb-4">
                    <h3 class="fw-bold mb-1">{{ config('app.name', 'Hotel Management System') }}</h3>
                    <h5 class="text-uppercase text-muted fw-bold mb-1">CASHIER SHIFT RECONCILIATION & Z-REPORT</h5>
                    <span class="badge {{ $shift->status === 'open' ? 'bg-success' : 'bg-secondary' }} px-3 py-2 text-uppercase">
                        {{ $shift->status === 'open' ? 'Active Shift' : 'Closed & Reconciled' }}
                    </span>
                </div>

                <!-- Shift Details Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 140px;">Shift Reference:</td>
                                <td class="fw-bold">#SH-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Shift Period:</td>
                                <td class="fw-bold">{{ $shift->shift_name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Staff / Cashier:</td>
                                <td class="fw-bold">{{ $shift->user->name }} ({{ $shift->user->department->name ?? 'Front Desk' }})</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-6">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <td class="text-muted" style="width: 140px;">Opened At:</td>
                                <td class="fw-bold">{{ $shift->opened_at->format('M d, Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Closed At:</td>
                                <td class="fw-bold">{{ $shift->closed_at ? $shift->closed_at->format('M d, Y H:i:s') : 'Still Open' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Duration:</td>
                                <td class="fw-bold">{{ $shift->closed_at ? $shift->opened_at->diffInHours($shift->closed_at) . ' hrs ' . ($shift->opened_at->diffInMinutes($shift->closed_at) % 60) . ' mins' : 'Ongoing' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Financial Balancing Summary -->
                <div class="card bg-light border mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold text-dark text-uppercase mb-3"><i class="fas fa-balance-scale me-2 text-primary"></i> Cash Drawer Balancing & Audit</h6>
                        <div class="row g-3 text-center">
                            <div class="col-4 border-end">
                                <small class="text-muted d-block text-uppercase">Opening Float</small>
                                <span class="fs-5 fw-bold text-dark">GH₵{{ number_format($shift->opening_float, 2) }}</span>
                            </div>
                            <div class="col-4 border-end">
                                <small class="text-muted d-block text-uppercase">System Expected Cash</small>
                                <span class="fs-5 fw-bold text-primary">GH₵{{ number_format($shift->expected_cash ?? $shift->calculateExpectedCash(), 2) }}</span>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block text-uppercase">Counted Physical Cash</small>
                                <span class="fs-5 fw-bold text-dark">GH₵{{ number_format($shift->actual_cash ?? 0, 2) }}</span>
                            </div>
                        </div>

                        @if($shift->status === 'closed')
                            <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Cash Discrepancy (Variance):</span>
                                <div>
                                    @if($shift->cash_difference == 0)
                                        <span class="badge bg-success fs-6 px-3 py-2"><i class="fas fa-check-circle me-1"></i> Perfectly Balanced (GH₵0.00)</span>
                                    @elseif($shift->cash_difference > 0)
                                        <span class="badge bg-info fs-6 px-3 py-2"><i class="fas fa-arrow-up me-1"></i> Cash Overage: +GH₵{{ number_format($shift->cash_difference, 2) }}</span>
                                    @else
                                        <span class="badge bg-danger fs-6 px-3 py-2"><i class="fas fa-exclamation-triangle me-1"></i> Cash Shortage: -GH₵{{ number_format(abs($shift->cash_difference), 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Collections by Method -->
                <h6 class="fw-bold text-dark text-uppercase mb-3"><i class="fas fa-wallet me-2 text-success"></i> Shift Revenue by Payment Channel</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Payment Method</th>
                                <th class="text-end">Amount Collected</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><i class="fas fa-money-bill-wave text-success me-2"></i> Cash Collections</td>
                                <td class="text-end fw-bold">GH₵{{ number_format($breakdown['cash'], 2) }}</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-mobile-alt text-info me-2"></i> Mobile Money (MoMo / Telecel)</td>
                                <td class="text-end fw-bold">GH₵{{ number_format($breakdown['mobile_money'], 2) }}</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-credit-card text-primary me-2"></i> Card / POS Terminals</td>
                                <td class="text-end fw-bold">GH₵{{ number_format($breakdown['card'], 2) }}</td>
                            </tr>
                            <tr>
                                <td><i class="fas fa-university text-secondary me-2"></i> Bank Wire / Transfers</td>
                                <td class="text-end fw-bold">GH₵{{ number_format($breakdown['bank_transfer'], 2) }}</td>
                            </tr>
                            <tr class="table-light fw-bold">
                                <td>Total Intake this Shift</td>
                                <td class="text-end fs-6 text-success">GH₵{{ number_format($shift->total_collected, 2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Handover Notes -->
                @if($shift->handover_notes)
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark text-uppercase mb-2"><i class="fas fa-comment-alt me-2 text-muted"></i> Handover Notes</h6>
                        <div class="p-3 bg-light rounded border">
                            {{ $shift->handover_notes }}
                        </div>
                    </div>
                @endif

                <!-- Signatures -->
                <div class="row mt-5 pt-4 border-top">
                    <div class="col-6 text-center">
                        <div class="border-bottom pb-4 mb-2" style="width: 80%; margin: 0 auto;"></div>
                        <p class="mb-0 fw-bold">{{ $shift->user->name }}</p>
                        <small class="text-muted">Cashier / Staff Signature</small>
                    </div>
                    <div class="col-6 text-center">
                        <div class="border-bottom pb-4 mb-2" style="width: 80%; margin: 0 auto;"></div>
                        <p class="mb-0 fw-bold">Duty Manager / Night Auditor</p>
                        <small class="text-muted">Supervisor Verification</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Auto-prompt to print after closing a shift --}}
@if(session('success') && str_contains(session('success'), 'closed'))
    <div class="modal fade" id="printPromptModal" tabindex="-1" aria-labelledby="printPromptLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center py-4">
                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                    <h5 class="fw-bold mb-2">Shift Closed Successfully</h5>
                    <p class="text-muted mb-4">Would you like to print the shift record now?</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('shifts.print', $shift) }}" target="_blank" class="btn btn-primary">
                            <i class="fas fa-print me-1"></i> Print Shift Record
                        </a>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Skip for Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var printModal = new bootstrap.Modal(document.getElementById('printPromptModal'));
                printModal.show();
            });
        </script>
    @endpush
@endif
@endsection
