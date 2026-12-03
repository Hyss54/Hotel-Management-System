<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shift Record #SH-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }} – Gold Plus Hotel</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #fff;
            color: #1e293b;
            padding: 24px 32px;
            font-size: 13px;
        }

        .print-header {
            text-align: center;
            border-bottom: 3px double #1d2e28;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .print-header h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1d2e28;
            margin-bottom: 2px;
        }

        .print-header h4 {
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .print-header .shift-ref {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1d2e28;
        }

        .print-header .shift-status {
            display: inline-block;
            padding: 3px 14px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-top: 6px;
        }

        .status-closed {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        .status-open {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .section-title {
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #1d2e28;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 10px;
            margin-top: 20px;
        }

        .detail-table {
            width: 100%;
            margin-bottom: 16px;
        }

        .detail-table td {
            padding: 5px 8px;
            vertical-align: top;
        }

        .detail-table .label {
            color: #64748b;
            font-weight: 500;
            width: 160px;
            white-space: nowrap;
        }

        .detail-table .value {
            font-weight: 600;
            color: #0f172a;
        }

        .balancing-grid {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .balancing-box {
            flex: 1;
            text-align: center;
            padding: 12px 8px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #f8fafc;
        }

        .balancing-box .box-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 600;
            display: block;
            margin-bottom: 4px;
        }

        .balancing-box .box-value {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
        }

        .variance-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-top: 8px;
        }

        .variance-balanced { background: #dcfce7; border-color: #86efac; }
        .variance-overage  { background: #dbeafe; border-color: #93c5fd; }
        .variance-shortage  { background: #fef2f2; border-color: #fca5a5; }

        .payment-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .payment-table th,
        .payment-table td {
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            font-size: 0.88rem;
        }

        .payment-table th {
            background: #f8fafc;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 600;
        }

        .payment-table .total-row {
            background: #f1f5f9;
            font-weight: 700;
        }

        .transaction-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 0.82rem;
        }

        .transaction-table th,
        .transaction-table td {
            padding: 6px 10px;
            border: 1px solid #e2e8f0;
        }

        .transaction-table th {
            background: #f8fafc;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #64748b;
            font-weight: 600;
        }

        .handover-box {
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #f8fafc;
            margin-bottom: 16px;
            white-space: pre-wrap;
            font-size: 0.88rem;
            line-height: 1.5;
        }

        .signature-row {
            display: flex;
            justify-content: space-between;
            gap: 40px;
            margin-top: 50px;
            page-break-inside: avoid;
        }

        .signature-block {
            flex: 1;
            text-align: center;
        }

        .signature-block .sig-line {
            border-bottom: 1px solid #1e293b;
            width: 80%;
            margin: 0 auto 8px;
            height: 40px;
        }

        .signature-block .sig-name {
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 2px;
        }

        .signature-block .sig-title {
            font-size: 0.75rem;
            color: #64748b;
        }

        .print-footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 0.72rem;
            color: #94a3b8;
        }

        /* Screen-only controls */
        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        @media print {
            body {
                padding: 0;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }

            .balancing-box {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .payment-table th,
            .transaction-table th,
            .payment-table .total-row {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .variance-balanced,
            .variance-overage,
            .variance-shortage {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    {{-- Screen-only action buttons --}}
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary btn-sm me-2">
            <i class="fas fa-print me-1"></i> Print Shift Record
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-times me-1"></i> Close
        </button>
    </div>

    {{-- ===== HEADER ===== --}}
    <div class="print-header">
        <h2>{{ config('app.name', 'Hotel Management System') }}</h2>
        <h4>Cashier Shift Record & Z-Report</h4>
        <div class="shift-ref">#SH-{{ str_pad($shift->id, 5, '0', STR_PAD_LEFT) }}</div>
        <div>
            <span class="print-header shift-status {{ $shift->status === 'open' ? 'status-open' : 'status-closed' }}">
                {{ $shift->status === 'open' ? 'Active Shift' : 'Closed & Reconciled' }}
            </span>
        </div>
    </div>

    {{-- ===== SHIFT DETAILS ===== --}}
    <div class="section-title"><i class="fas fa-info-circle me-1"></i> Shift Details</div>
    <div style="display:flex; gap: 20px;">
        <table class="detail-table" style="flex:1">
            <tr>
                <td class="label">Shift Period:</td>
                <td class="value">{{ $shift->shift_name }}</td>
            </tr>
            <tr>
                <td class="label">Staff / Cashier:</td>
                <td class="value">{{ $shift->user->name }}</td>
            </tr>
            <tr>
                <td class="label">Department:</td>
                <td class="value">{{ $shift->user->department->name ?? 'Front Desk' }}</td>
            </tr>
        </table>
        <table class="detail-table" style="flex:1">
            <tr>
                <td class="label">Opened At:</td>
                <td class="value">{{ $shift->opened_at->format('M d, Y H:i:s') }}</td>
            </tr>
            <tr>
                <td class="label">Closed At:</td>
                <td class="value">{{ $shift->closed_at ? $shift->closed_at->format('M d, Y H:i:s') : 'Still Open' }}</td>
            </tr>
            <tr>
                <td class="label">Duration:</td>
                <td class="value">
                    @if($shift->closed_at)
                        {{ $shift->opened_at->diffInHours($shift->closed_at) }} hrs {{ $shift->opened_at->diffInMinutes($shift->closed_at) % 60 }} mins
                    @else
                        Ongoing
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== CASH DRAWER BALANCING ===== --}}
    <div class="section-title"><i class="fas fa-balance-scale me-1"></i> Cash Drawer Balancing & Audit</div>
    <div class="balancing-grid">
        <div class="balancing-box">
            <span class="box-label">Opening Float</span>
            <span class="box-value">GH₵{{ number_format($shift->opening_float, 2) }}</span>
        </div>
        <div class="balancing-box">
            <span class="box-label">System Expected Cash</span>
            <span class="box-value" style="color: #2563eb;">GH₵{{ number_format($shift->expected_cash ?? $shift->calculateExpectedCash(), 2) }}</span>
        </div>
        <div class="balancing-box">
            <span class="box-label">Counted Physical Cash</span>
            <span class="box-value">GH₵{{ number_format($shift->actual_cash ?? 0, 2) }}</span>
        </div>
    </div>

    @if($shift->status === 'closed')
        <div class="variance-line {{ $shift->cash_difference == 0 ? 'variance-balanced' : ($shift->cash_difference > 0 ? 'variance-overage' : 'variance-shortage') }}">
            <span style="font-weight:600;">Cash Discrepancy (Variance):</span>
            <span style="font-weight:700;">
                @if($shift->cash_difference == 0)
                    ✓ Perfectly Balanced (GH₵0.00)
                @elseif($shift->cash_difference > 0)
                    ▲ Cash Overage: +GH₵{{ number_format($shift->cash_difference, 2) }}
                @else
                    ▼ Cash Shortage: -GH₵{{ number_format(abs($shift->cash_difference), 2) }}
                @endif
            </span>
        </div>
    @endif

    {{-- ===== REVENUE BY PAYMENT CHANNEL ===== --}}
    <div class="section-title"><i class="fas fa-wallet me-1"></i> Shift Revenue by Payment Channel</div>
    <table class="payment-table">
        <thead>
            <tr>
                <th>Payment Method</th>
                <th style="text-align:right;">Amount Collected</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><i class="fas fa-money-bill-wave text-success me-1"></i> Cash Collections</td>
                <td style="text-align:right; font-weight:600;">GH₵{{ number_format($breakdown['cash'], 2) }}</td>
            </tr>
            <tr>
                <td><i class="fas fa-mobile-alt text-info me-1"></i> Mobile Money (MoMo / Telecel)</td>
                <td style="text-align:right; font-weight:600;">GH₵{{ number_format($breakdown['mobile_money'], 2) }}</td>
            </tr>
            <tr>
                <td><i class="fas fa-credit-card text-primary me-1"></i> Card / POS Terminals</td>
                <td style="text-align:right; font-weight:600;">GH₵{{ number_format($breakdown['card'], 2) }}</td>
            </tr>
            <tr>
                <td><i class="fas fa-university text-secondary me-1"></i> Bank Wire / Transfers</td>
                <td style="text-align:right; font-weight:600;">GH₵{{ number_format($breakdown['bank_transfer'], 2) }}</td>
            </tr>
            <tr class="total-row">
                <td>Total Intake this Shift</td>
                <td style="text-align:right; font-size: 1rem; color: #16a34a;">GH₵{{ number_format($shift->total_collected, 2) }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ===== TRANSACTION LIST ===== --}}
    @if($shift->payments->count() > 0)
        <div class="section-title"><i class="fas fa-receipt me-1"></i> Transaction Details ({{ $shift->payments->count() }} transactions)</div>
        <table class="transaction-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Time</th>
                    <th>Customer</th>
                    <th>Room</th>
                    <th>Method</th>
                    <th style="text-align:right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shift->payments->sortBy('created_at') as $index => $payment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $payment->created_at->format('H:i:s') }}</td>
                        <td>{{ $payment->bill->customer->name ?? '—' }}</td>
                        <td>{{ $payment->bill->booking->room->room_number ?? '—' }}</td>
                        <td>{{ ucwords(str_replace('_', ' ', $payment->method)) }}</td>
                        <td style="text-align:right; font-weight:600;">GH₵{{ number_format($payment->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- ===== HANDOVER NOTES ===== --}}
    @if($shift->handover_notes)
        <div class="section-title"><i class="fas fa-comment-alt me-1"></i> Handover Notes</div>
        <div class="handover-box">{{ $shift->handover_notes }}</div>
    @endif

    {{-- ===== SIGNATURES ===== --}}
    <div class="signature-row">
        <div class="signature-block">
            <div class="sig-line"></div>
            <div class="sig-name">{{ $shift->user->name }}</div>
            <div class="sig-title">Cashier / Staff Signature</div>
        </div>
        <div class="signature-block">
            <div class="sig-line"></div>
            <div class="sig-name">Duty Manager / Night Auditor</div>
            <div class="sig-title">Supervisor Verification</div>
        </div>
    </div>

    {{-- ===== FOOTER ===== --}}
    <div class="print-footer">
        Printed on {{ now()->format('M d, Y \a\t H:i:s') }} by {{ auth()->user()->name }}
        &nbsp;•&nbsp; {{ config('app.name', 'Hotel Management System') }}
        &nbsp;•&nbsp; This is a system-generated document.
    </div>

    <script>
        // Auto-trigger print dialog when page loads
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 400);
        });
    </script>
</body>

</html>
