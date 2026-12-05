<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Gold Plus Hotel — Easy User Guide</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 14mm 14mm 16mm 14mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-banner {
            background-color: #1d2e28;
            color: #ffffff;
            padding: 16px 18px;
            border-radius: 6px;
            margin-bottom: 14px;
        }
        .header-tag {
            display: inline-block;
            background-color: #eab308;
            color: #1d2e28;
            font-weight: bold;
            font-size: 9px;
            padding: 3px 8px;
            border-radius: 10px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .header-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }
        .header-subtitle {
            font-size: 10.5px;
            color: #e2e8f0;
            margin: 0;
        }
        .intro-box {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #1d2e28;
            padding: 9px 12px;
            border-radius: 4px;
            margin-bottom: 14px;
        }
        .section-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 11px;
            page-break-inside: avoid;
        }
        .section-head {
            background-color: #f1f5f9;
            padding: 7px 11px;
            border-bottom: 1px solid #cbd5e1;
        }
        .section-head-table {
            width: 100%;
            border-collapse: collapse;
        }
        .num-badge {
            display: inline-block;
            min-width: 20px;
            padding: 2px 5px;
            text-align: center;
            border-radius: 10px;
            color: #ffffff;
            font-weight: bold;
            font-size: 9.5px;
            margin-right: 6px;
            vertical-align: middle;
        }
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
        }
        .who-badge {
            display: inline-block;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #334155;
            font-size: 8.5px;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 10px;
        }
        .section-body {
            padding: 9px 12px;
        }
        .section-summary {
            margin: 0 0 7px 0;
            color: #475569;
        }
        .step-list {
            margin: 0 0 8px 0;
            padding-left: 18px;
        }
        .step-list li {
            margin-bottom: 4px;
        }
        .tip-box {
            background-color: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 3px solid #eab308;
            padding: 6px 9px;
            border-radius: 4px;
            font-size: 9.5px;
            color: #451a03;
        }
        .shot-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            background-color: #f8fafc;
            margin: 6px 0 8px 0;
            padding: 4px;
            text-align: center;
        }
        .shot-img {
            width: 340px;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        .shot-caption {
            font-size: 8.5px;
            color: #475569;
            margin-top: 4px;
            text-align: left;
        }
        .cheat-title {
            font-size: 13px;
            font-weight: bold;
            color: #1d2e28;
            margin: 14px 0 6px 0;
        }
        .cheat-table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        .cheat-table th {
            background-color: #1d2e28;
            color: #ffffff;
            text-align: left;
            padding: 7px 9px;
            font-size: 10px;
        }
        .cheat-table td {
            border: 1px solid #cbd5e1;
            padding: 6px 9px;
            font-size: 9.5px;
            vertical-align: top;
        }
        .cheat-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .footer {
            margin-top: 12px;
            text-align: center;
            font-size: 8.5px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header-banner">
        <div class="header-tag">Easy Step-by-Step User Guide</div>
        <div class="header-title">Gold Plus Hotel Management System</div>
        <p class="header-subtitle">
            Simple instructions for Front Desk, Kitchen, Bar, Laundry, Housekeeping, and Admin — easy enough for anyone to follow!
        </p>
    </div>

    <div class="intro-box">
        <strong>How This System Works (In 10 Seconds):</strong>
        Each person logs in, uses their own simple buttons on the left menu, and the hotel system keeps rooms, clean bed sheets, orders, and guest bills connected automatically.
        In the Admin screen, <strong>VIEW</strong> means look, <strong>CREATE</strong> means add new, <strong>EDIT</strong> means change, and <strong>DELETE</strong> means remove.
    </div>

    @foreach($sections as $section)
        <div class="section-card">
            <div class="section-head">
                <table class="section-head-table">
                    <tr>
                        <td>
                            <span class="num-badge" style="background-color: {{ $section['color'] }};">{{ $section['number'] }}</span>
                            <span class="section-title">{{ $section['title'] }}</span>
                        </td>
                        <td style="text-align: right;">
                            <span class="who-badge">{{ $section['who'] }}</span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="section-body">
                <p class="section-summary">{{ $section['summary'] }}</p>
                @if(!empty($section['screenshot']) && file_exists(public_path($section['screenshot'])))
                    @php
                        $imgData = base64_encode(file_get_contents(public_path($section['screenshot'])));
                    @endphp
                    <div class="shot-box">
                        <img class="shot-img" src="data:image/jpeg;base64,{{ $imgData }}" alt="{{ $section['title'] }}">
                        @if(!empty($section['screenshot_caption']))
                            <div class="shot-caption"><strong>Screen preview:</strong> {{ $section['screenshot_caption'] }}</div>
                        @endif
                    </div>
                @endif
                <ol class="step-list">
                    @foreach($section['steps'] as $step)
                        <li>{{ $step }}</li>
                    @endforeach
                </ol>
                <div class="tip-box">
                    <strong>Remember:</strong> {{ $section['tip'] }}
                </div>
            </div>
        </div>
    @endforeach

    <div class="cheat-title">Quick "I Want To..." Cheat Sheet</div>
    <table class="cheat-table">
        <thead>
            <tr>
                <th style="width: 38%;">I Want To...</th>
                <th>Where To Click</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cheatSheet as $row)
                <tr>
                    <td><strong>{{ $row['goal'] }}</strong></td>
                    <td>{{ $row['where'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Gold Plus Hotel Management System &bull; Staff User Guide &bull; Currency: GH&#8373;
    </div>
</body>
</html>
