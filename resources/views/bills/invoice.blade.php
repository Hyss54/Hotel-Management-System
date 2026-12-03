<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice {{ $bill->bill_number }}</title>
    <style>
        @page {
            size: A5 portrait;
            margin: 12mm;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9px;
            color: #333;
            line-height: 1.35;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
        }

        p {
            margin: 2px 0;
        }

        .invoice-box {
            width: 100%;
            padding: 0;
            margin: 0;
        }

        /* Centered logo header */
        .logo-header {
            text-align: center;
            margin-bottom: 8px;
            padding-bottom: 6px;
            border-bottom: 1.5px solid #eab308;
        }

        .logo-header img {
            height: 34px;
            margin-bottom: 3px;
        }

        .hotel-name {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }

        .hotel-info {
            font-size: 7.5px;
            color: #555;
            word-wrap: break-word;
        }

        /* Invoice meta row */
        .invoice-meta-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .invoice-meta-row td {
            vertical-align: middle;
        }

        .invoice-title {
            font-size: 14px;
            font-weight: bold;
            color: #3b82f6;
        }

        .invoice-meta {
            font-size: 8px;
            text-align: right;
        }

        /* Details row */
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .details-table td {
            vertical-align: top;
            font-size: 8px;
            word-wrap: break-word;
        }

        .section-label {
            font-weight: bold;
            font-size: 8px;
            color: #666;
            margin-bottom: 2px;
        }

        /* Items table */
        .items-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            margin-bottom: 6px;
        }

        .items-table th {
            background: #f8fafc;
            padding: 4px 5px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 8.5px;
        }

        .items-table td {
            padding: 4px 5px;
            border-bottom: 1px solid #eee;
            font-size: 8.5px;
            word-wrap: break-word;
            vertical-align: top;
        }

        .items-sublist {
            font-size: 7.5px;
            color: #555;
            padding-left: 8px;
            margin-top: 2px;
        }

        .text-right {
            text-align: right !important;
        }

        /* Totals */
        .totals-table {
            width: 60%;
            float: right;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 2px 5px;
            font-size: 8.5px;
        }

        .totals-table .total-row {
            font-size: 10.5px;
            font-weight: bold;
            border-top: 1.5px solid #eab308;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 5px;
            border-radius: 3px;
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }

        .status-issued {
            background: #dbeafe;
            color: #1e40af;
        }

        .footer {
            clear: both;
            margin-top: 10px;
            text-align: center;
            color: #777;
            font-size: 7.5px;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
    </style>
</head>

<body>
    <div class="invoice-box">

        {{-- Centered logo --}}
        <div class="logo-header">
            @php
                $logoPath = public_path('images/logo-invoice.jpg');
                $logoSrc = null;
                if (file_exists($logoPath)) {
                    $logoSrc = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
                }
            @endphp
            @if($logoSrc)
                <img src="{{ $logoSrc }}" alt="Gold Plus Hotel Logo"><br>
            @endif
            <div class="hotel-name">Gold Plus Hotel</div>
            <div class="hotel-info">Abuakwa, Housing Road, Kumasi Ashanti Region, GPS: AH-1127-2941<br>Phone: +233 (0)55 932 5033, +233 (0)36 219 5756</div>
        </div>

        {{-- Invoice meta row --}}
        <table class="invoice-meta-row">
            <tr>
                <td style="width: 32%;">
                    <span class="invoice-title">INVOICE</span>
                </td>
                <td style="width: 68%;" class="invoice-meta">
                    <strong>#{{ $bill->bill_number }}</strong> |
                    {{ ($bill->issued_at ?? $bill->created_at)?->format('M d, Y') ?? now()->format('M d, Y') }} |
                    <span class="status-badge status-{{ $bill->status == 'paid' ? 'paid' : 'issued' }}">
                        {{ $bill->status }}
                    </span>
                </td>
            </tr>
        </table>

        {{-- Billed To / Stay Details --}}
        <table class="details-table">
            <tr>
                <td style="width: 48%; padding-right: 6px;">
                    <div class="section-label">Billed To:</div>
                    <strong>{{ $bill->customer?->name ?? 'Guest' }}</strong><br>
                    @if($bill->customer?->organization)
                        {{ $bill->customer->organization->name }}<br>
                    @endif
                    {{ $bill->customer?->phone ?? '' }}
                    @if($bill->customer?->email)<br>{{ $bill->customer->email }}@endif
                </td>
                <td style="width: 52%; padding-left: 6px;" class="text-right">
                    @if($bill->booking)
                        <div class="section-label" style="text-align: right;">Stay Details:</div>
                        Room: {{ $bill->booking->room?->room_number ?? 'N/A' }}
                        @if($bill->booking->room?->roomType)
                            ({{ $bill->booking->room->roomType->name }})
                        @endif<br>
                        In: {{ $bill->booking->check_in_date?->format('M d, Y') ?? 'N/A' }} |
                        Out: {{ $bill->booking->check_out_date?->format('M d, Y') ?? 'N/A' }}<br>
                        Duration: {{ $bill->booking->nights ?? 0 }} Night(s)
                    @endif
                </td>
            </tr>
        </table>

        {{-- Items --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 70%;">Description</th>
                    <th class="text-right" style="width: 30%;">Amount (GH₵)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Accommodation Charge</strong>
                        @if($bill->booking)
                            <span style="color:#666;">({{ $bill->booking->nights ?? 0 }} night(s) - Room {{ $bill->booking->room?->room_number ?? 'N/A' }})</span>
                        @endif
                    </td>
                    <td class="text-right">GH₵{{ number_format($bill->room_charge, 2) }}</td>
                </tr>

                <tr>
                    <td>
                        <strong>Restaurant & Kitchen Orders</strong>
                        @if($bill->booking && $bill->booking->kitchenOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                            <div class="items-sublist">
                                @foreach($bill->booking->kitchenOrders->where('status', '!=', 'cancelled') as $order)
                                    @foreach($order->items as $item)
                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td class="text-right">GH₵{{ number_format($bill->kitchen_charge, 2) }}</td>
                </tr>

                <tr>
                    <td>
                        <strong>Bar & Drink Orders</strong>
                        @if($bill->booking && $bill->booking->barOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                            <div class="items-sublist">
                                @foreach($bill->booking->barOrders->where('status', '!=', 'cancelled') as $order)
                                    @foreach($order->items as $item)
                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td class="text-right">GH₵{{ number_format($bill->bar_charge, 2) }}</td>
                </tr>

                <tr>
                    <td>
                        <strong>Laundry Services</strong>
                        @if($bill->booking && $bill->booking->laundryOrders->where('status', '!=', 'cancelled')->isNotEmpty())
                            <div class="items-sublist">
                                @foreach($bill->booking->laundryOrders->where('status', '!=', 'cancelled') as $order)
                                    @foreach($order->items as $item)
                                        <div>• {{ $item->item_name }} ({{ $item->quantity }}x @ GH₵{{ number_format($item->unit_price, 2) }}) — GH₵{{ number_format($item->total, 2) }}</div>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    </td>
                    <td class="text-right">GH₵{{ number_format($bill->laundry_charge, 2) }}</td>
                </tr>

                <tr>
                    <td>
                        <strong>Other Services / Charges</strong>
                        @if($bill->notes)
                            <div class="items-sublist">• {{ $bill->notes }}</div>
                        @endif
                    </td>
                    <td class="text-right">GH₵{{ number_format($bill->other_charges, 2) }}</td>
                </tr>
            </tbody>
        </table>

        {{-- Totals --}}
        <table class="totals-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">GH₵{{ number_format($bill->total_amount + $bill->discount, 2) }}</td>
            </tr>
            @if($bill->discount > 0)
                <tr>
                    <td>Discount:</td>
                    <td class="text-right">-GH₵{{ number_format($bill->discount, 2) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>Total Amount:</td>
                <td class="text-right">GH₵{{ number_format($bill->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Paid Amount:</td>
                <td class="text-right">GH₵{{ number_format($bill->paid_amount, 2) }}</td>
            </tr>
            <tr>
                <td style="color: #ef4444; font-weight: bold;">Balance Due:</td>
                <td class="text-right" style="color: #ef4444; font-weight: bold;">
                    GH₵{{ number_format($bill->balance, 2) }}</td>
            </tr>
        </table>

        <div class="footer">
            <p>Thank you for choosing Gold Plus Hotel!</p>
            <p>Generated by {{ $bill->createdBy->name ?? 'System' }} on {{ now()->format('M d, Y H:i') }}</p>
        </div>
    </div>
</body>

</html>