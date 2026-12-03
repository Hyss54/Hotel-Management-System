@extends('layouts.app')

@section('title', 'Invoice ' . $bill->bill_number)
@section('page_title', 'Bill Details: ' . $bill->bill_number)

@section('content')
    @include('partials.pending-orders-alert', ['pendingOrders' => $pendingOrders ?? [], 'context' => 'bill'])

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4" id="invoice">
                <div class="card-body p-5">

                    {{-- Centered logo (visible in print, hidden on screen where left-aligned version shows) --}}
                    <div class="print-logo-center text-center" style="display: none;">
                        <img src="{{ asset('images/logo.png') }}" alt="Gold Plus Hotel Logo" style="height: 50px; margin-bottom: 4px;">
                        <h3 class="fw-bold mb-0" style="color: var(--accent-color); font-size: 18px;">Gold Plus Hotel</h3>
                        <div style="font-size: 11px; color: #555;">Abuakwa, Housing Road, Kumasi Ashanti Region, GPS: AH-1127-2941 | Phone: +233 (0)55 932 5033, +233 (0)36 219 5756</div>
                        <hr style="margin: 6px 0; border-color: #eab308; border-width: 2px;">
                    </div>

                    {{-- Screen header (hidden in print) --}}
                    <div class="row mb-4 screen-header">
                        <div class="col-sm-6">
                            <img src="{{ asset('images/logo.png') }}" alt="Gold Plus Hotel Logo" style="height: 60px; margin-bottom: 8px;">
                            <h3 class="fw-bold mb-1" style="color: var(--accent-color);">Gold Plus Hotel</h3>
                            <div>Abuakwa, Housing Road, Kumasi</div>
                            <div>GPS: AH-1127-2941</div>
                            <div>Phone: +233 (0)55 932 5033, +233 (0)36 219 5756</div>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h4 class="text-primary mb-1">INVOICE</h4>
                            <div><strong>Invoice No:</strong> {{ $bill->bill_number }}</div>
                            <div><strong>Date:</strong> {{ $bill->issued_at->format('M d, Y') }}</div>
                            <div><strong>Status:</strong> <span
                                    class="badge bg-{{ $bill->status == 'paid' ? 'success' : ($bill->status == 'partial' ? 'warning' : 'primary') }} fs-6">{{ strtoupper($bill->status) }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Print-only invoice meta row --}}
                    <div class="print-invoice-meta" style="display: none;">
                        <table style="width: 100%; margin-bottom: 6px;">
                            <tr>
                                <td style="width: 50%; font-size: 16px; font-weight: bold; color: #3b82f6;">INVOICE</td>
                                <td style="width: 50%; text-align: right; font-size: 10px;">
                                    <strong>Invoice No:</strong> {{ $bill->bill_number }} |
                                    <strong>Date:</strong> {{ $bill->issued_at->format('M d, Y') }} |
                                    <strong>Status:</strong> {{ strtoupper($bill->status) }}
                                </td>
                            </tr>
                        </table>
                    </div>

                    {{-- Billed To / Stay Details --}}
                    <div class="row mb-5 details-row">
                        <div class="col-sm-6">
                            <h6 class="text-muted mb-2">Billed To:</h6>
                            <strong>{{ $bill->customer->name }}</strong><br>
                            @if($bill->customer->organization)
                                {{ $bill->customer->organization->name }}<br>
                            @endif
                            {{ $bill->customer->phone }}<br>
                            {{ $bill->customer->email ?? '' }}
                        </div>
                        <div class="col-sm-6 text-sm-end">
                            @if($bill->booking)
                                <h6 class="text-muted mb-2">Stay Details:</h6>
                                <strong>Room {{ $bill->booking->room->room_number }}</strong>
                                ({{ $bill->booking->room->roomType->name }})<br>
                                Check-in: {{ $bill->booking->check_in_date->format('M d, Y') }}<br>
                                Check-out: {{ $bill->booking->check_out_date->format('M d, Y') }}<br>
                                Duration: {{ $bill->booking->nights }} Night(s)
                            @endif
                        </div>
                    </div>

                    {{-- Charges table --}}
                    <div class="table-responsive mb-4">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Description</th>
                                    <th class="text-end">Amount (GH₵)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        Accommodation Charge
                                        {{ $bill->booking ? '(' . $bill->booking->nights . ' nights)' : '' }}
                                    </td>
                                    <td class="text-end">GH₵{{ number_format($bill->room_charge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        Restaurant & Kitchen Orders
                                        @if($bill->booking && $bill->booking->kitchenOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                                            <div class="small text-muted ps-2 mt-1">
                                                @foreach($bill->booking->kitchenOrders->where('status', '!=', 'cancelled') as $order)
                                                    @foreach($order->items as $item)
                                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end">GH₵{{ number_format($bill->kitchen_charge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        Bar & Drink Orders
                                        @if($bill->booking && $bill->booking->barOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                                            <div class="small text-muted ps-2 mt-1">
                                                @foreach($bill->booking->barOrders->where('status', '!=', 'cancelled') as $order)
                                                    @foreach($order->items as $item)
                                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end">GH₵{{ number_format($bill->bar_charge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        Laundry Services
                                        @if($bill->booking && $bill->booking->laundryOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                                            <div class="small text-muted ps-2 mt-1">
                                                @foreach($bill->booking->laundryOrders->where('status', '!=', 'cancelled') as $order)
                                                    @foreach($order->items as $item)
                                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                                    @endforeach
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="text-end">GH₵{{ number_format($bill->laundry_charge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>
                                        Other Services / Charges
                                        @if($bill->notes)
                                            <div class="small text-muted ps-2 mt-1">• {{ $bill->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end">GH₵{{ number_format($bill->other_charges, 2) }}</td>
                                </tr>
                            </tbody>
                            <tfoot class="border-top-0">
                                <tr>
                                    <td class="text-end text-muted pb-1 pt-3">Subtotal:</td>
                                    <td class="text-end pb-1 pt-3">
                                        GH₵{{ number_format($bill->total_amount + $bill->discount, 2) }}</td>
                                </tr>
                                @if($bill->discount > 0)
                                    <tr>
                                        <td class="text-end text-muted py-1 border-0">Discount:</td>
                                        <td class="text-end text-success py-1 border-0">
                                            -GH₵{{ number_format($bill->discount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td class="text-end fw-bold pb-2 pt-1 border-0 fs-5">Total Amount:</td>
                                    <td class="text-end fw-bold pb-2 pt-1 border-0 fs-5">
                                        GH₵{{ number_format($bill->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end text-muted py-1">Amount Paid:</td>
                                    <td class="text-end py-1">GH₵{{ number_format($bill->paid_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="text-end fw-bold pt-2 text-danger fs-5 bg-light rounded-start">Balance Due:
                                    </td>
                                    <td class="text-end fw-bold pt-2 text-danger fs-5 bg-light rounded-end">
                                        GH₵{{ number_format($bill->balance, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($bill->notes)
                        <div class="text-muted small"><strong>Notes:</strong> {{ $bill->notes }}</div>
                    @endif
                    <div class="text-center text-muted mt-5 pt-3 border-top small print-footer">
                        Thank you for staying at Gold Plus Hotel. We hope to see you again soon!
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Section -->
        <div class="col-lg-4">
            <!-- Actions -->
            <div class="card mb-3">
                <div class="card-body text-center">
                    <a href="{{ route('bills.invoice', $bill) }}" id="downloadPdfBtn" class="btn btn-outline-primary w-100 mb-2">
                        <i class="fas fa-download"></i> Download PDF Invoice (A5)
                    </a>
                    <button type="button" id="printBillBtn" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-print"></i> Print View (A5)
                    </button>
                </div>
            </div>

            @if($bill->balance > 0)
                <!-- Record Payment block -->
                <div class="card">
                    <div class="card-header bg-success text-white">Record Payment</div>
                    <div class="card-body">
                        <form action="{{ route('bills.payment', $bill) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Payment Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">GH₵</span>
                                    <input type="number" name="amount" class="form-control" step="0.01"
                                        max="{{ $bill->balance }}" value="{{ $bill->balance }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="method" class="form-select" required>
                                    <option value="cash">Cash</option>
                                    <option value="card">Credit/Debit Card</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Transaction ID (Optional)</label>
                                <input type="text" name="transaction_id" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Submit Payment</button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Payment History -->
            @if($bill->payments->count() > 0)
                <div class="card mt-3">
                    <div class="card-header">Payment History</div>
                    <ul class="list-group list-group-flush">
                        @foreach($bill->payments as $payment)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>GH₵{{ number_format($payment->amount, 2) }}</strong><br>
                                    <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $payment->method)) }}</small>
                                </div>
                                <div class="text-end">
                                    <small class="d-block text-muted">{{ $payment->paid_at->format('M d, H:i') }}</small>
                                    <small class="text-muted" style="font-size: 0.7em;">Ref: {{ $payment->reference }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

<style>
    @media print {
        @page {
            size: A5 portrait;
            margin: 12mm;
        }

        /* Hide non-invoice elements */
        #sidebar, .sidebar-backdrop, .top-navbar, .col-lg-4,
        nav, header, footer, .page-header, .breadcrumb, .btn, .alert, .d-print-none {
            display: none !important;
        }

        #content, .main-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        #invoice {
            position: static !important;
            width: 100% !important;
            max-width: 100% !important;
        }

        /* Show print-only elements, hide screen-only elements */
        .print-logo-center {
            display: block !important;
            text-align: center !important;
        }
        .print-logo-center img {
            height: 36px !important;
            margin-bottom: 3px !important;
        }
        .screen-header {
            display: none !important;
        }
        .print-invoice-meta {
            display: block !important;
        }

        /* Base typography tuned for A5 (148mm x 210mm) */
        body {
            font-size: 10px !important;
            line-height: 1.35 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Remove card styling */
        .card, #invoice {
            border: none !important;
            box-shadow: none !important;
            margin: 0 !important;
        }

        .card-body {
            padding: 0 !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        /* Reset Bootstrap row negative margins */
        .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        /* Force side-by-side columns */
        .details-row {
            display: flex !important;
            flex-wrap: nowrap !important;
            width: 100% !important;
            margin-bottom: 6px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .details-row .col-sm-6 {
            width: 50% !important;
            max-width: 50% !important;
            flex: 0 0 50% !important;
            padding: 0 4px !important;
            font-size: 9px !important;
        }

        .col-lg-8 {
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
            padding: 0 !important;
        }

        /* Typography */
        h3 {
            font-size: 15px !important;
            margin-bottom: 2px !important;
        }

        h4 {
            font-size: 14px !important;
            margin-bottom: 2px !important;
        }

        h6 {
            font-size: 10px !important;
            margin-bottom: 2px !important;
        }

        .badge {
            font-size: 8.5px !important;
            padding: 2px 6px !important;
        }

        /* Reduce spacing */
        .mb-4, .mb-5 {
            margin-bottom: 6px !important;
        }

        .p-5 {
            padding: 0 !important;
        }

        /* Table styling */
        .table {
            width: 100% !important;
            table-layout: fixed !important;
        }

        .table th {
            padding: 4px 6px !important;
            font-size: 9.5px !important;
        }

        .table td {
            padding: 4px 6px !important;
            font-size: 9.5px !important;
            word-wrap: break-word !important;
        }

        .fs-5 {
            font-size: 11.5px !important;
        }

        /* Footer */
        .print-footer {
            margin-top: 8px !important;
            padding-top: 6px !important;
            font-size: 8.5px !important;
        }

        /* Hide non-invoice elements */
        .col-lg-4, nav, .sidebar, .navbar, header, footer,
        .page-header, .breadcrumb, .btn, .alert, .d-print-none {
            display: none !important;
        }
    }
</style>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pendingOrders = @json($pendingOrders ?? []);
            const downloadBtn = document.getElementById('downloadPdfBtn');
            const printBtn = document.getElementById('printBillBtn');

            if (printBtn) {
                printBtn.addEventListener('click', function () {
                    if (pendingOrders.length === 0) {
                        window.print();
                        return;
                    }
                    window.showPendingOrdersWarning(pendingOrders, {
                        title: 'Pending Orders Alert Before Printing!',
                        intro: 'This guest still has pending/uncompleted orders before printing the bill:',
                        confirmText: 'Print Anyway',
                        cancelText: 'Cancel & Review',
                        onConfirm: function () {
                            window.print();
                        }
                    });
                });
            }

            if (downloadBtn && pendingOrders.length > 0) {
                downloadBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const href = downloadBtn.getAttribute('href');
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
            }
        });
    </script>
@endpush