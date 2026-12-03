@extends('layouts.app')

@section('title', 'Billing & Payments')
@section('page_title', 'Billing')

@section('content')
    <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <span class="fw-bold">Recent Bills</span>
            <a href="{{ route('bills.create') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Generate Bill
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Bill No.</th>
                            <th>Guest</th>
                            <th>Amount</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                            <tr>
                                <td><strong>{{ $bill->bill_number }}</strong><br><small
                                        class="text-muted">{{ $bill->issued_at->format('M d, Y') }}</small></td>
                                <td>{{ $bill->customer->name }}</td>
                                <td>GH₵{{ number_format($bill->total_amount, 2) }}</td>
                                <td class="{{ $bill->balance > 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                    GH₵{{ number_format($bill->balance, 2) }}
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match ($bill->status) {
                                            'paid' => 'success',
                                            'partial' => 'warning',
                                            'issued' => 'primary',
                                            'cancelled' => 'danger',
                                            default => 'secondary'
                                        };
                                        $billPendingOrders = $pendingOrdersByBill[$bill->id] ?? [];
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">{{ ucfirst($bill->status) }}</span>
                                    @if(!empty($billPendingOrders))
                                        <span class="badge bg-warning text-dark ms-1" title="Guest has pending laundry, food, or bar orders">
                                            <i class="fas fa-exclamation-triangle me-1"></i>{{ count($billPendingOrders) }} Pending
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('bills.show', $bill) }}" class="btn btn-sm btn-primary"><i
                                            class="fas fa-eye"></i> View</a>
                                    <a href="{{ route('bills.invoice', $bill) }}"
                                        class="btn btn-sm btn-outline-secondary bill-pdf-link"
                                        data-pending-orders='@json($billPendingOrders)'><i
                                            class="fas fa-download"></i> PDF</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">No bills generated yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $bills->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.bill-pdf-link').forEach(function (link) {
                link.addEventListener('click', function (e) {
                    const pendingOrders = JSON.parse(link.getAttribute('data-pending-orders') || '[]');
                    if (pendingOrders.length === 0) {
                        return;
                    }
                    e.preventDefault();
                    const href = link.getAttribute('href');
                    window.showPendingOrdersWarning(pendingOrders, {
                        title: 'Pending Orders Alert Before Printing!',
                        intro: 'This guest still has pending/uncompleted orders before downloading the A5 invoice PDF:',
                        confirmText: 'Download PDF Anyway',
                        cancelText: 'Cancel & Review',
                        onConfirm: function () {
                            window.location.href = href;
                        }
                    });
                });
            });
        });
    </script>
@endpush