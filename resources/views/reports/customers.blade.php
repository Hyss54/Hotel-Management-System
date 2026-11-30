@extends('layouts.app')

@section('title', 'Guest Report')
@section('page_title', 'Guest Stay & Check-In Report')

@push('styles')
<style>
    @media print {
        .d-print-none {
            display: none !important;
        }
        .report-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .report-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 d-print-none">
        <div>
            <h5 class="mb-0 fw-bold"><i class="fas fa-users-viewfinder me-2 text-primary"></i> Guest Stays & Check-In/Out Report</h5>
            <small class="text-muted">Filtered overview of all hotel guests, corporate accounts, check-in dates, and departures.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reports.customers.export', request()->query()) }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel me-1"></i> Export to Excel (CSV)
            </a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-print me-1"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card-body bg-light border-bottom d-print-none p-3">
        <form method="GET" action="{{ route('reports.customers') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted mb-1">Search Guest / Phone</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control"
                        placeholder="Guest name, phone, email..." value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">From (Check-In)</label>
                <input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">To (Check-Out)</label>
                <input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Stay Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Checked In</option>
                    <option value="checked_out" {{ request('status') === 'checked_out' ? 'selected' : '' }}>Checked Out</option>
                    <option value="reserved" {{ request('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label small text-muted mb-1">Organization</label>
                <select name="organization_id" class="form-select form-select-sm">
                    <option value="">All Types & Orgs</option>
                    @foreach($organizations as $org)
                        <option value="{{ $org->id }}" {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                            {{ $org->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-1 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-filter"></i>
                </button>
                @if(request()->hasAny(['search', 'from', 'to', 'status', 'organization_id']))
                    <a href="{{ route('reports.customers') }}" class="btn btn-sm btn-outline-secondary" title="Clear Filters">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Printable Report Body -->
    <div class="card-body p-4" id="print-area">
        <div class="report-header text-center mb-4 pb-3 border-bottom">
            <h2 class="fw-bold mb-1">{{ config('app.name', 'Hotel Management System') }}</h2>
            <h4 class="text-uppercase mb-1 text-muted fw-bold">Guest Stay & Accommodation Report</h4>
            <p class="mb-0 text-muted small">Generated on: {{ now()->format('M d, Y H:i:s') }}</p>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Guest Name</th>
                        <th>Contact Info</th>
                        <th>Type / Organization</th>
                        <th>Room</th>
                        <th>Check-In Date</th>
                        <th>Check-Out Date</th>
                        <th class="text-center">Nights</th>
                        <th>Status</th>
                        <th class="text-end">Room Charge</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->customer?->name ?? 'Unknown Guest' }}</strong>
                                <small class="text-muted d-block font-monospace">#{{ $booking->booking_number }}</small>
                            </td>
                            <td>
                                <small>
                                    <i class="fas fa-phone fa-sm text-muted me-1"></i> {{ $booking->customer?->phone ?? 'N/A' }}<br>
                                    @if($booking->customer?->email)
                                        <i class="fas fa-envelope fa-sm text-muted me-1"></i> {{ $booking->customer->email }}
                                    @endif
                                </small>
                            </td>
                            <td>
                                @if($booking->customer?->organization)
                                    <span class="badge bg-info-subtle text-info border">
                                        <i class="fas fa-building me-1"></i> {{ $booking->customer->organization->name }}
                                    </span>
                                @elseif($booking->customer?->type === 'organization')
                                    <span class="badge bg-info-subtle text-info border">Corporate</span>
                                @else
                                    <span class="badge bg-light text-dark border">Individual</span>
                                @endif
                            </td>
                            <td>
                                @if($booking->room)
                                    <span class="badge bg-dark">Room {{ $booking->room->room_number }}</span>
                                    <small class="text-muted d-block">{{ $booking->room->roomType?->name ?? '' }}</small>
                                @else
                                    <span class="text-muted">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $booking->check_in_date?->format('M d, Y') ?? 'N/A' }}</span>
                                @if($booking->checked_in_at)
                                    <small class="text-muted d-block">{{ $booking->checked_in_at->format('h:i A') }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $booking->check_out_date?->format('M d, Y') ?? 'N/A' }}</span>
                                @if($booking->checked_out_at)
                                    <small class="text-muted d-block">{{ $booking->checked_out_at->format('h:i A') }}</small>
                                @endif
                            </td>
                            <td class="text-center fw-bold">{{ $booking->nights }}</td>
                            <td>
                                @php
                                    $statusClasses = [
                                        'reserved' => 'bg-warning text-dark',
                                        'checked_in' => 'bg-success text-white',
                                        'checked_out' => 'bg-secondary text-white',
                                        'cancelled' => 'bg-danger text-white',
                                    ];
                                @endphp
                                <span class="badge {{ $statusClasses[$booking->status] ?? 'bg-light text-dark' }} text-capitalize">
                                    {{ str_replace('_', ' ', $booking->status) }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-dark">
                                GH₵{{ number_format($booking->room_charge, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="fas fa-users-slash fa-2x mb-2 opacity-50"></i>
                                <p class="mb-0">No guest records found matching the specified criteria.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="card-footer d-print-none bg-white border-0 mt-3 px-0">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>

        <div class="mt-5 text-end d-print-inline-block w-100" style="page-break-inside: avoid;">
            <p class="mb-5">Authorized Signature & Stamp:</p>
            <p>___________________________</p>
        </div>
    </div>
</div>
@endsection
