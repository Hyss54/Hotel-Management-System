@extends('layouts.app')

@section('title', 'Manage Booking')
@section('page_title', 'Booking: ' . $booking->booking_number)

@section('content')
    @include('partials.pending-orders-alert', ['pendingOrders' => $pendingOrders ?? [], 'context' => 'checkout'])

    @php
        $canExtendStay = in_array($booking->status, ['reserved', 'checked_in'])
            && !$booking->bill
            && auth()->user()->canPerformAction('edit-bookings', 'manage-bookings', 'admin|management|front_desk');
    @endphp

    <div class="row">
        <!-- Booking Details -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header border-bottom-0 pb-0 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Booking Details</h5>
                        <span
                            class="badge bg-{{ $booking->status == 'checked_in' ? 'success' : ($booking->status == 'checked_out' ? 'secondary' : 'primary') }} fs-6">
                            {{ mb_strtoupper(str_replace('_', ' ', $booking->status)) }}
                        </span>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted mb-1">Guest Information</h6>
                            <strong>{{ $booking->customer->name }}</strong><br>
                            <i class="fas fa-phone fa-fw text-muted"></i> {{ $booking->customer->phone }}<br>
                            @if($booking->customer->organization)
                                <i class="fas fa-building fa-fw text-muted"></i> {{ $booking->customer->organization->name }}
                            @endif
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h6 class="text-muted mb-1">Room Information</h6>
                            <strong>Room {{ $booking->room->room_number }}</strong>
                            ({{ $booking->room->roomType->name }})<br>
                            {{ $booking->adults }} Adults, {{ $booking->children }} Children<br>
                            GH₵{{ number_format($booking->room_charge, 2) }} Total Room Charge
                        </div>
                    </div>

                    <div class="row bg-light rounded p-3 mb-4">
                        <div class="col-6 col-md-3 border-end">
                            <small class="text-muted d-block">Check-in Date</small>
                            <strong>{{ $booking->check_in_date->format('M d, Y') }}</strong>
                        </div>
                        <div class="col-6 col-md-3 border-end">
                            <small class="text-muted d-block">Check-out Date</small>
                            <div class="d-flex align-items-center flex-wrap gap-1">
                                <strong>{{ $booking->check_out_date->format('M d, Y') }}</strong>
                                @if($canExtendStay)
                                    <button type="button"
                                        class="btn btn-link btn-sm p-0 ms-1 text-primary text-decoration-none"
                                        data-bs-toggle="modal" data-bs-target="#extendStayModal"
                                        title="Edit Check-out Date / Extend Stay">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="col-6 col-md-3 border-end mt-3 mt-md-0">
                            <small class="text-muted d-block">Duration</small>
                            <strong>{{ $booking->nights }} Night(s)</strong>
                        </div>
                        <div class="col-6 col-md-3 mt-3 mt-md-0">
                            <small class="text-muted d-block">Created By</small>
                            <strong>{{ $booking->createdBy->name ?? 'System' }}</strong>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-wrap gap-2">
                        @if($booking->status == 'reserved')
                            <form action="{{ route('bookings.check-in', $booking) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success"><i class="fas fa-sign-in-alt"></i> Check In
                                    Guest</button>
                            </form>
                            @if($canExtendStay)
                                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#extendStayModal">
                                    <i class="fas fa-calendar-plus"></i> Extend Stay
                                </button>
                            @endif
                        @elseif($booking->status == 'checked_in')
                            <form action="{{ route('bookings.check-out', $booking) }}" method="POST" class="d-inline" id="checkoutForm"
                                @if(empty($pendingOrders))
                                    data-confirm="Are you sure you want to check out this guest? This will generate their final bill and mark the room for cleaning." data-confirm-title="Confirm Guest Check Out" data-confirm-btn="Yes, Check Out & Generate Bill"
                                @endif>
                                @csrf
                                <input type="hidden" name="confirm_pending_orders" id="confirm_pending_orders" value="0">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-sign-out-alt"></i> Check Out Guest (Generate Bill)
                                </button>
                            </form>
                            @if($canExtendStay)
                                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal"
                                    data-bs-target="#extendStayModal">
                                    <i class="fas fa-calendar-plus"></i> Extend Stay
                                </button>
                            @endif
                            <a href="{{ route('kitchen.create', ['booking_id' => $booking->id]) }}"
                                class="btn btn-outline-primary"><i class="fas fa-utensils"></i> Add Kitchen Order</a>
                            <a href="{{ route('laundry.create', ['booking_id' => $booking->id]) }}"
                                class="btn btn-outline-info"><i class="fas fa-tshirt"></i> Add Laundry</a>
                            <a href="{{ route('bar.create', ['booking_id' => $booking->id]) }}"
                                class="btn btn-outline-warning"><i class="fas fa-glass-martini-alt"></i> Add Bar Order</a>
                        @endif

                        @if($booking->bill)
                            <a href="{{ route('bills.show', $booking->bill) }}" class="btn btn-primary"><i
                                    class="fas fa-file-invoice"></i> View Bill</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Charges Summary -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">Unbilled Services</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Accommodation ({{ $booking->nights }} nights)
                            <span>GH₵{{ number_format($booking->room_charge, 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Kitchen Orders ({{ $booking->kitchenOrders->where('status', '!=', 'cancelled')->count() }})
                            <span>GH₵{{ number_format($booking->kitchenOrders->where('status', '!=', 'cancelled')->sum('total_amount'), 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            Laundry Orders ({{ $booking->laundryOrders->where('status', '!=', 'cancelled')->count() }})
                            <span>GH₵{{ number_format($booking->laundryOrders->where('status', '!=', 'cancelled')->sum('total_amount'), 2) }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-bottom">
                            Bar Orders ({{ $booking->barOrders->where('status', '!=', 'cancelled')->count() }})
                            <span>GH₵{{ number_format($booking->barOrders->where('status', '!=', 'cancelled')->sum('total_amount'), 2) }}</span>
                        </li>
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center px-0 fw-bold fs-5 border-0 pt-3">
                            Total Accrued
                            @php
                                $totalAccrued = $booking->room_charge +
                                    $booking->kitchenOrders->where('status', '!=', 'cancelled')->sum('total_amount') +
                                    $booking->laundryOrders->where('status', '!=', 'cancelled')->sum('total_amount') +
                                    $booking->barOrders->where('status', '!=', 'cancelled')->sum('total_amount');
                            @endphp
                            <span>GH₵{{ number_format($totalAccrued, 2) }}</span>
                        </li>
                    </ul>
                    <div class="text-muted small text-center">
                        * The final bill may vary based on added services and discounts.
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($canExtendStay)
        <div class="modal fade" id="extendStayModal" tabindex="-1" aria-labelledby="extendStayModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form action="{{ route('bookings.extend', $booking) }}" method="POST" id="extendStayForm">
                        @csrf
                        @method('PATCH')
                        <div class="modal-header bg-light">
                            <h5 class="modal-title" id="extendStayModalLabel">
                                <i class="fas fa-calendar-plus text-success me-2"></i>Extend / Update Stay
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="bg-light rounded p-3 mb-3 small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Room</span>
                                    <strong>Room {{ $booking->room->room_number }} ({{ $booking->room->roomType->name }})</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Rate per Night</span>
                                    <strong>GH₵{{ number_format($booking->room->roomType->price_per_night, 2) }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-muted">Check-in Date</span>
                                    <strong>{{ $booking->check_in_date->format('M d, Y') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span class="text-muted">Current Check-out</span>
                                    <strong>{{ $booking->check_out_date->format('M d, Y') }} ({{ $booking->nights }} night(s))</strong>
                                </div>
                            </div>

                            @if(!empty($nextReservation))
                                <div class="alert alert-warning py-2 px-3 small mb-3">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Next reservation for Room {{ $booking->room->room_number }} starts on
                                    <strong>{{ $nextReservation->check_in_date->format('M d, Y') }}</strong>
                                    ({{ $nextReservation->customer->name ?? 'Reserved Guest' }}).
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label small text-muted mb-1">Quick Extend from Current Check-out</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-success quick-extend-btn" data-add-nights="1">+1 Night</button>
                                    <button type="button" class="btn btn-sm btn-outline-success quick-extend-btn" data-add-nights="2">+2 Nights</button>
                                    <button type="button" class="btn btn-sm btn-outline-success quick-extend-btn" data-add-nights="3">+3 Nights</button>
                                    <button type="button" class="btn btn-sm btn-outline-success quick-extend-btn" data-add-nights="7">+7 Nights</button>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="extend_check_out_date" class="form-label fw-semibold">New Check-out Date *</label>
                                <input type="date" name="check_out_date" id="extend_check_out_date"
                                    class="form-control @error('check_out_date') is-invalid @enderror"
                                    min="{{ $booking->check_in_date->copy()->addDay()->format('Y-m-d') }}"
                                    value="{{ old('check_out_date', $booking->check_out_date->copy()->addDay()->format('Y-m-d')) }}"
                                    required>
                                @error('check_out_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="border rounded p-3 bg-white small">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">New Duration</span>
                                    <span>
                                        <strong id="extendNewNights">{{ $booking->nights + 1 }}</strong> Night(s)
                                        <span id="extendNightsDelta" class="badge bg-success-subtle text-success ms-1">+1 night</span>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="text-muted">Charge Adjustment</span>
                                    <span id="extendPriceDiff" class="fw-semibold text-success">+GH₵{{ number_format($booking->room->roomType->price_per_night, 2) }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-2">
                                    <span class="fw-semibold">New Total Room Charge</span>
                                    <strong class="fs-6 text-primary" id="extendNewRoomCharge">GH₵{{ number_format(($booking->nights + 1) * $booking->room->roomType->price_per_night, 2) }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success" id="extendStaySubmitBtn">
                                <i class="fas fa-save me-1"></i> Save & Update Stay
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@if($canExtendStay)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkInIso = @json($booking->check_in_date->format('Y-m-d'));
                const currentCheckOutIso = @json($booking->check_out_date->format('Y-m-d'));
                const currentNights = {{ (int) $booking->nights }};
                const currentRoomCharge = {{ (float) $booking->room_charge }};
                const nightlyRate = {{ (float) $booking->room->roomType->price_per_night }};

                const checkOutInput = document.getElementById('extend_check_out_date');
                const newNightsEl = document.getElementById('extendNewNights');
                const deltaEl = document.getElementById('extendNightsDelta');
                const priceDiffEl = document.getElementById('extendPriceDiff');
                const newChargeEl = document.getElementById('extendNewRoomCharge');
                const submitBtn = document.getElementById('extendStaySubmitBtn');
                const extendModalEl = document.getElementById('extendStayModal');

                const MS_PER_DAY = 86400000;

                function parseIsoDateUtc(isoDate) {
                    if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) return null;
                    const parts = isoDate.split('-').map(Number);
                    return Date.UTC(parts[0], parts[1] - 1, parts[2]);
                }

                function formatUtcAsIso(utcMs) {
                    const d = new Date(utcMs);
                    const y = d.getUTCFullYear();
                    const m = String(d.getUTCMonth() + 1).padStart(2, '0');
                    const day = String(d.getUTCDate()).padStart(2, '0');
                    return y + '-' + m + '-' + day;
                }

                function formatCurrency(amount) {
                    return 'GH₵' + Number(amount).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                }

                function updateExtendPreview() {
                    if (!checkOutInput) return;

                    const checkInUtc = parseIsoDateUtc(checkInIso);
                    const currentCheckOutUtc = parseIsoDateUtc(currentCheckOutIso);
                    const newCheckOutUtc = parseIsoDateUtc(checkOutInput.value);

                    if (checkInUtc === null || newCheckOutUtc === null || newCheckOutUtc <= checkInUtc) {
                        newNightsEl.textContent = '0';
                        deltaEl.textContent = 'Invalid date';
                        deltaEl.className = 'badge bg-danger-subtle text-danger ms-1';
                        priceDiffEl.textContent = formatCurrency(0);
                        priceDiffEl.className = 'fw-semibold text-muted';
                        newChargeEl.textContent = formatCurrency(0);
                        submitBtn.disabled = true;
                        return;
                    }

                    const newNights = Math.round((newCheckOutUtc - checkInUtc) / MS_PER_DAY);
                    const diffNights = newNights - currentNights;
                    const newRoomCharge = newNights * nightlyRate;
                    const priceDiff = newRoomCharge - currentRoomCharge;

                    newNightsEl.textContent = String(newNights);
                    newChargeEl.textContent = formatCurrency(newRoomCharge);

                    if (diffNights > 0) {
                        deltaEl.textContent = '+' + diffNights + ' night' + (diffNights === 1 ? '' : 's');
                        deltaEl.className = 'badge bg-success-subtle text-success ms-1';
                    } else if (diffNights < 0) {
                        deltaEl.textContent = diffNights + ' night' + (diffNights === -1 ? '' : 's');
                        deltaEl.className = 'badge bg-warning-subtle text-warning ms-1';
                    } else {
                        deltaEl.textContent = 'No change';
                        deltaEl.className = 'badge bg-secondary-subtle text-secondary ms-1';
                    }

                    if (priceDiff > 0) {
                        priceDiffEl.textContent = '+' + formatCurrency(priceDiff);
                        priceDiffEl.className = 'fw-semibold text-success';
                    } else if (priceDiff < 0) {
                        priceDiffEl.textContent = '-' + formatCurrency(Math.abs(priceDiff));
                        priceDiffEl.className = 'fw-semibold text-warning';
                    } else {
                        priceDiffEl.textContent = formatCurrency(0);
                        priceDiffEl.className = 'fw-semibold text-muted';
                    }

                    submitBtn.disabled = (currentCheckOutUtc === newCheckOutUtc);
                }

                document.querySelectorAll('.quick-extend-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const addNights = parseInt(this.dataset.addNights, 10) || 1;
                        const currentCheckOutUtc = parseIsoDateUtc(currentCheckOutIso);
                        if (currentCheckOutUtc !== null && checkOutInput) {
                            checkOutInput.value = formatUtcAsIso(currentCheckOutUtc + addNights * MS_PER_DAY);
                            updateExtendPreview();
                        }
                    });
                });

                if (checkOutInput) {
                    checkOutInput.addEventListener('change', updateExtendPreview);
                    checkOutInput.addEventListener('input', updateExtendPreview);
                    updateExtendPreview();
                }

                @if($errors->has('check_out_date'))
                    if (extendModalEl && typeof bootstrap !== 'undefined') {
                        new bootstrap.Modal(extendModalEl).show();
                    }
                @endif
            });
        </script>
    @endpush
@endif

@if(!empty($pendingOrders))
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const checkoutForm = document.getElementById('checkoutForm');
                const confirmInput = document.getElementById('confirm_pending_orders');
                const pendingOrders = @json($pendingOrders);

                if (checkoutForm && pendingOrders.length > 0) {
                    checkoutForm.addEventListener('submit', function (e) {
                        if (checkoutForm.dataset.pendingConfirmed === 'true') {
                            return true;
                        }
                        e.preventDefault();
                        window.showPendingOrdersWarning(pendingOrders, {
                            title: 'Pending Orders Before Check-Out!',
                            intro: 'This guest still has pending/uncompleted orders before leaving the hotel:',
                            confirmText: 'Check Out Anyway',
                            cancelText: 'Go Back & Resolve',
                            onConfirm: function () {
                                confirmInput.value = '1';
                                checkoutForm.dataset.pendingConfirmed = 'true';
                                checkoutForm.submit();
                            }
                        });
                    });
                }
            });
        </script>
    @endpush
@endif