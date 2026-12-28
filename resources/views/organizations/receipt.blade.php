@extends('layouts.app')

@section('title', 'Organizational Receipt - ' . $organization->name)
@section('page_title', 'Aggregated Receipt: ' . $organization->name)

@section('content')
    @php
        $receiptNumber = 'ORG-' . str_pad($organization->id, 4, '0', STR_PAD_LEFT) . '-' . now()->format('Ymd');
        $totalNights = $bookings->sum(fn ($b) => $b->nights ?: (max(1, (int) \Carbon\Carbon::parse($b->check_in_date)->diffInDays(\Carbon\Carbon::parse($b->check_out_date)))));
        $uniqueGuests = $bookings->pluck('customer_id')->unique()->count();
        if ($bookings->isEmpty()) {
            $statusLabel = 'NO BILLS';
            $statusClass = 'secondary';
        } elseif ($balance <= 0) {
            $statusLabel = 'PAID';
            $statusClass = 'success';
        } elseif ($totalPaid > 0) {
            $statusLabel = 'PARTIAL';
            $statusClass = 'warning text-dark';
        } else {
            $statusLabel = 'UNPAID';
            $statusClass = 'danger';
        }
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 d-print-none">
        <div class="text-muted small">
            <i class="fas fa-info-circle me-1"></i>
            Aggregated corporate statement combining all billed stays for <strong>{{ $organization->name }}</strong>.
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('organizations.show', $organization) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back to Organization
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fas fa-print me-1"></i> Print Receipt
            </button>
        </div>
    </div>

    <div class="card shadow-sm border-0 mx-auto print-receipt" style="max-width: 980px;">
        <div class="card-body p-4 p-md-5">

            {{-- ── Header: Hotel Brand & Receipt Meta ─────────────────── --}}
            <div class="receipt-header d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <x-application-logo class="receipt-logo flex-shrink-0" alt="Gold Plus Hotel Logo" />
                    <div>
                        <h3 class="fw-bold mb-1 hotel-brand-name">GOLD PLUS HOTEL</h3>
                        <div class="text-muted small lh-sm">
                            <div>Abuakwa, Housing Road, Kumasi, Ashanti Region</div>
                            <div>GPS: AH-1127-2941</div>
                            <div>Tel: +233 (0)55 932 5033 &nbsp;|&nbsp; +233 (0)36 219 5756</div>
                        </div>
                    </div>
                </div>

                <div class="text-md-end ms-md-auto">
                    <div class="text-uppercase fw-bold receipt-title mb-1">Aggregated Receipt</div>
                    <div class="small text-muted"><strong>Receipt No:</strong> {{ $receiptNumber }}</div>
                    <div class="small text-muted"><strong>Date Issued:</strong> {{ now()->format('M d, Y') }}</div>
                    <div class="mt-2">
                        <span class="badge bg-{{ $statusClass }} px-3 py-1 status-badge">{{ $statusLabel }}</span>
                    </div>
                </div>
            </div>

            {{-- ── Two-Column Info Strip: Organization + Statement Summary ── --}}
            <div class="row g-3 mb-4 info-grid">
                <div class="col-sm-7">
                    <div class="info-box h-100">
                        <div class="info-box-label">Billed To (Organization)</div>
                        <div class="fw-bold fs-6 text-dark mb-1">{{ $organization->name }}</div>
                        <div class="small text-muted lh-base">
                            @if($organization->registration_number)
                                <div><strong>Reg No:</strong> {{ $organization->registration_number }}</div>
                            @endif
                            @if($organization->address)
                                <div>{{ $organization->address }}</div>
                            @endif
                            @if($organization->phone)
                                <div><strong>Phone:</strong> {{ $organization->phone }}</div>
                            @endif
                            @if($organization->email)
                                <div><strong>Email:</strong> {{ $organization->email }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="info-box info-box-accent h-100">
                        <div class="info-box-label">Statement Overview</div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Guests Billed</span>
                            <span class="fw-semibold">{{ $uniqueGuests }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total Bookings / Nights</span>
                            <span class="fw-semibold">{{ $bookings->count() }} / {{ $totalNights }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Grand Total</span>
                            <span class="fw-semibold">GH₵{{ number_format($grandTotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Total Paid</span>
                            <span class="fw-semibold text-success">GH₵{{ number_format($totalPaid, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small pt-2 mt-1 border-top">
                            <span class="fw-bold text-dark">Balance Due</span>
                            <span class="fw-bold {{ $balance > 0 ? 'text-danger' : 'text-success' }}">
                                GH₵{{ number_format($balance, 2) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Occupancy & Charge Breakdown Table ─────────────────── --}}
            <div class="mb-4">
                <div class="section-heading">Occupancy &amp; Billing Breakdown</div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0 receipt-table">
                        <thead>
                            <tr>
                                <th style="width: 3%;">#</th>
                                <th style="width: 20%;">Guest / Bill Ref</th>
                                <th style="width: 12%;">Room</th>
                                <th style="width: 10%;">Check-In</th>
                                <th style="width: 10%;">Check-Out</th>
                                <th class="text-center" style="width: 5%;">Nts</th>
                                <th class="text-end" style="width: 8%;">Room</th>
                                <th class="text-end" style="width: 7%;">Kitchen</th>
                                <th class="text-end" style="width: 6%;">Bar</th>
                                <th class="text-end" style="width: 7%;">Laundry</th>
                                <th class="text-end" style="width: 12%;">Total / Bal.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $index => $booking)
                                @php
                                    $bill = $booking->bill;
                                    $nights = $booking->nights ?: max(1, (int) \Carbon\Carbon::parse($booking->check_in_date)->diffInDays(\Carbon\Carbon::parse($booking->check_out_date)));
                                @endphp
                                <tr>
                                    <td class="text-muted text-center">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $booking->customer->name }}</div>
                                        <div class="tiny-meta text-muted">
                                            {{ $bill->bill_number ?? ('BK-' . $booking->booking_number) }}
                                            @if($bill->other_charges > 0)
                                                &middot; Other: GH₵{{ number_format($bill->other_charges, 2) }}
                                            @endif
                                            @if($bill->discount > 0)
                                                &middot; <span class="text-success">Disc: -GH₵{{ number_format($bill->discount, 2) }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $booking->room->room_number }}</div>
                                        <div class="tiny-meta text-muted">{{ $booking->room->roomType->name }}</div>
                                    </td>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($booking->check_in_date)->format('M d, Y') }}</td>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($booking->check_out_date)->format('M d, Y') }}</td>
                                    <td class="text-center">{{ $nights }}</td>
                                    <td class="text-end num">{{ number_format($bill->room_charge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($bill->kitchen_charge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($bill->bar_charge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($bill->laundry_charge, 2) }}</td>
                                    <td class="text-end num">
                                        <div class="fw-semibold">GH₵{{ number_format($bill->total_amount, 2) }}</div>
                                        <div class="tiny-meta {{ $bill->balance > 0 ? 'text-danger' : 'text-success' }}">
                                            Bal: GH₵{{ number_format($bill->balance, 2) }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4 text-muted">
                                        No billed bookings found for this organization.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($bookings->count() > 0)
                            <tfoot>
                                <tr class="receipt-table-foot fw-bold">
                                    <td colspan="5" class="text-end">Column Totals (GH₵)</td>
                                    <td class="text-center">{{ $totalNights }}</td>
                                    <td class="text-end num">{{ number_format($totalRoomCharge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($totalKitchenCharge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($totalBarCharge, 2) }}</td>
                                    <td class="text-end num">{{ number_format($totalLaundryCharge, 2) }}</td>
                                    <td class="text-end num">GH₵{{ number_format($grandTotal, 2) }}</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            {{-- ── Summary Totals & Terms ─────────────────────────────── --}}
            @if($bookings->count() > 0)
                <div class="row g-4 align-items-start bottom-grid">
                    <div class="col-md-6">
                        <div class="terms-box h-100">
                            <div class="fw-bold small text-uppercase text-dark mb-1">Terms &amp; Conditions</div>
                            <p class="small text-muted mb-2">
                                This receipt aggregates individual billed stays for guests registered under
                                <strong>{{ $organization->name }}</strong>. All charges are quoted in Ghana Cedis (GH₵)
                                and are subject to Gold Plus Hotel policy. Late check-out may incur additional charges.
                            </p>
                            @if($organization->notes)
                                <div class="small pt-2 border-top text-muted">
                                    <strong>Account Notes:</strong> {{ $organization->notes }}
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-sm mb-0 summary-table">
                            <tbody>
                                <tr>
                                    <td>Total Accommodation</td>
                                    <td class="text-end num">GH₵{{ number_format($totalRoomCharge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total Kitchen Services</td>
                                    <td class="text-end num">GH₵{{ number_format($totalKitchenCharge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total Bar Services</td>
                                    <td class="text-end num">GH₵{{ number_format($totalBarCharge, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Total Laundry Services</td>
                                    <td class="text-end num">GH₵{{ number_format($totalLaundryCharge, 2) }}</td>
                                </tr>
                                @if($totalOtherCharges > 0)
                                    <tr>
                                        <td>Other Charges</td>
                                        <td class="text-end num">GH₵{{ number_format($totalOtherCharges, 2) }}</td>
                                    </tr>
                                @endif
                                @if($totalDiscount > 0)
                                    <tr class="text-success">
                                        <td>Total Discount Applied</td>
                                        <td class="text-end num">-GH₵{{ number_format($totalDiscount, 2) }}</td>
                                    </tr>
                                @endif
                                <tr class="summary-grand-total">
                                    <td class="fw-bold">Grand Total</td>
                                    <td class="text-end fw-bold num">GH₵{{ number_format($grandTotal, 2) }}</td>
                                </tr>
                                <tr class="text-success">
                                    <td class="fw-semibold">Total Paid</td>
                                    <td class="text-end fw-semibold num">GH₵{{ number_format($totalPaid, 2) }}</td>
                                </tr>
                                <tr class="{{ $balance > 0 ? 'summary-balance-due' : 'summary-balance-paid' }}">
                                    <td class="fw-bold">Balance Due</td>
                                    <td class="text-end fw-bold num">GH₵{{ number_format($balance, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- ── Signatures ─────────────────────────────────────────── --}}
            <div class="row mt-5 pt-3 signature-row">
                <div class="col-6 text-center">
                    <div class="signature-line mx-auto"></div>
                    <div class="fw-semibold small text-dark">Authorized Signature</div>
                    <div class="tiny-meta text-muted">Gold Plus Hotel</div>
                </div>
                <div class="col-6 text-center">
                    <div class="signature-line mx-auto"></div>
                    <div class="fw-semibold small text-dark">Received / Acknowledged By</div>
                    <div class="tiny-meta text-muted">{{ $organization->name }}</div>
                </div>
            </div>

            {{-- ── Footer ─────────────────────────────────────────────── --}}
            <div class="receipt-footer text-center mt-4 pt-3 border-top tiny-meta text-muted">
                Printed on {{ now()->format('M d, Y \a\t H:i') }} by {{ auth()->user()->name }}
                &nbsp;&bull;&nbsp; Gold Plus Hotel &nbsp;&bull;&nbsp; Thank you for your patronage.
            </div>
        </div>
    </div>

    <style>
        .print-receipt {
            border-radius: 10px;
            background: #fff;
        }

        .receipt-header {
            border-bottom: 3px solid #eab308;
        }

        .receipt-logo {
            height: 60px;
            width: auto;
            max-width: 110px;
            object-fit: contain;
            display: block;
        }

        .hotel-brand-name {
            color: #1d2e28;
            letter-spacing: 0.02em;
            font-size: 1.45rem;
        }

        .receipt-title {
            color: #1d2e28;
            font-size: 1.15rem;
            letter-spacing: 0.06em;
        }

        .info-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            background: #f8fafc;
        }

        .info-box-accent {
            border-left: 3px solid #eab308;
        }

        .info-box-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #64748b;
            margin-bottom: 6px;
        }

        .section-heading {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #1d2e28;
            background: #f1f5f9;
            border-left: 3px solid #1d2e28;
            padding: 7px 12px;
            margin-bottom: 10px;
            border-radius: 0 4px 4px 0;
        }

        .receipt-table {
            font-size: 0.82rem;
            border-color: #cbd5e1;
        }

        .receipt-table thead th {
            background: #1d2e28;
            color: #fff;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-weight: 600;
            border-color: #1d2e28;
            padding: 8px 6px;
            vertical-align: middle;
        }

        .receipt-table tbody td {
            padding: 7px 6px;
            border-color: #e2e8f0;
        }

        .receipt-table-foot td {
            background: #f1f5f9;
            border-color: #cbd5e1;
            padding: 7px 6px;
            font-size: 0.8rem;
        }

        .num {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .tiny-meta {
            font-size: 0.71rem;
            line-height: 1.3;
        }

        .terms-box {
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 14px 16px;
            background: #fcfcfd;
        }

        .summary-table {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            overflow: hidden;
            font-size: 0.88rem;
        }

        .summary-table td {
            padding: 8px 12px;
            border-color: #e2e8f0;
        }

        .summary-grand-total td {
            background: #1d2e28;
            color: #fff;
            border-color: #1d2e28;
            font-size: 0.96rem;
        }

        .summary-balance-due td {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
            font-size: 0.96rem;
        }

        .summary-balance-paid td {
            background: #dcfce7;
            color: #166534;
            border-color: #bbf7d0;
            font-size: 0.96rem;
        }

        .signature-line {
            border-bottom: 1px solid #334155;
            width: 72%;
            height: 44px;
            margin-bottom: 6px;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 12mm;
            }

            #sidebar,
            .sidebar-backdrop,
            .top-navbar,
            nav,
            header,
            footer,
            .page-header,
            .breadcrumb,
            .btn,
            .d-print-none {
                display: none !important;
            }

            #content,
            .main-container,
            body > .d-flex {
                display: block !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            body {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                font-size: 10px !important;
            }

            .print-receipt {
                max-width: 100% !important;
                width: 100% !important;
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
            }

            .print-receipt .card-body {
                padding: 0 !important;
            }

            .receipt-header {
                display: flex !important;
                flex-wrap: nowrap !important;
                justify-content: space-between !important;
            }

            .receipt-logo {
                height: 48px !important;
                max-width: 90px !important;
            }

            .hotel-brand-name {
                font-size: 16px !important;
            }

            .receipt-title {
                font-size: 13px !important;
            }

            .info-grid,
            .bottom-grid,
            .signature-row {
                display: flex !important;
                flex-wrap: nowrap !important;
            }

            .info-grid .col-sm-7 {
                width: 58% !important;
            }

            .info-grid .col-sm-5 {
                width: 42% !important;
            }

            .bottom-grid .col-md-6 {
                width: 50% !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            .receipt-table {
                font-size: 8.5px !important;
            }

            .receipt-table thead th {
                font-size: 7.5px !important;
                padding: 5px 4px !important;
                background: #1d2e28 !important;
                color: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .receipt-table tbody td,
            .receipt-table-foot td {
                padding: 5px 4px !important;
            }

            .receipt-table-foot td,
            .info-box,
            .section-heading,
            .summary-grand-total td,
            .summary-balance-due td,
            .summary-balance-paid td,
            .status-badge {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .signature-row,
            .bottom-grid {
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .signature-line {
                height: 36px !important;
            }
        }
    </style>
@endsection
