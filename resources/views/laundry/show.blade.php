@extends('layouts.app')

@section('title', 'Manage Laundry Order')
@section('page_title', 'Order: ' . $laundry->order_number)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header border-bottom-0 pb-0 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Laundry Order Details</h5>
                        <span
                            class="badge bg-{{ $laundry->status == 'delivered' ? 'success' : ($laundry->status == 'cancelled' ? 'danger' : 'primary') }} fs-6">
                            {{ mb_strtoupper(str_replace('_', ' ', $laundry->status)) }}
                        </span>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted mb-1">Guest Information</h6>
                            <strong>{{ $laundry->customer->name }}</strong><br>
                            <i class="fas fa-phone fa-fw text-muted"></i> {{ $laundry->customer->phone }}
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <h6 class="text-muted mb-1">Booking Information</h6>
                            @if($laundry->booking)
                                <strong>Room {{ $laundry->booking->room->room_number }}</strong><br>
                                Booking: {{ $laundry->booking->booking_number }}
                            @else
                                <span class="text-muted">Walk-in Customer (No Booking)</span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-light rounded p-3 mb-4">
                        <div class="row">
                            <div class="col-md-6 border-end">
                                <small class="text-muted d-block">Created At</small>
                                <strong>{{ $laundry->created_at->format('M d, Y - H:i') }}</strong>
                            </div>
                            <div class="col-md-6 mt-3 mt-md-0 pl-md-3">
                                <small class="text-muted d-block">Expected Delivery</small>
                                <strong>{{ $laundry->due_date ? $laundry->due_date->format('M d, Y - H:i') : 'Not Specified' }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted">Order Details / Requests</h6>
                        <div class="p-3 border rounded bg-white">
                            {{ $laundry->notes ?: 'No notes provided.' }}
                        </div>
                    </div>

                    @if($laundry->items->isNotEmpty())
                        <div class="mb-4">
                            <h6 class="text-muted">Order Items &amp; Pricing</h6>
                            @if($laundry->total_amount <= 0 && $laundry->status !== 'cancelled')
                                <div class="alert alert-warning py-2 small mb-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    This laundry order currently shows <strong>GH₵0.00</strong>. Enter the item unit price(s) below and click <strong>Update Item Prices &amp; Sync Bill</strong> so it is added to the guest's bill.
                                </div>
                            @endif
                            <form action="{{ route('laundry.update', $laundry) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Item</th>
                                                <th style="width: 110px;">Qty</th>
                                                <th style="width: 150px;">Unit Price (GH₵)</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($laundry->items as $idx => $item)
                                                <tr>
                                                    <td>
                                                        {{ $item->item_name }}
                                                        @if($item->notes)
                                                            <div class="small text-muted">{{ $item->notes }}</div>
                                                        @endif
                                                        <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" name="items[{{ $idx }}][quantity]"
                                                            class="form-control form-control-sm" min="1"
                                                            value="{{ $item->quantity }}" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="items[{{ $idx }}][unit_price]"
                                                            class="form-control form-control-sm" step="0.01" min="0"
                                                            value="{{ number_format($item->unit_price, 2, '.', '') }}" required>
                                                    </td>
                                                    <td class="text-end fw-semibold">
                                                        GH₵{{ number_format($item->total, 2) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-save me-1"></i> Update Item Prices &amp; Sync Bill
                                </button>
                            </form>
                        </div>
                    @endif

                    @if(!$laundry->booking && isset($customerBookings) && $customerBookings->isNotEmpty())
                        <div class="mb-4 p-3 border border-warning rounded bg-warning-subtle">
                            <h6 class="fw-bold mb-2"><i class="fas fa-link me-1"></i> Link to Guest Booking</h6>
                            <p class="small text-muted mb-2">This laundry order is currently marked as Walk-in and is not included on a room bill. Link it to a booking to add its cost to the total bill:</p>
                            <form action="{{ route('laundry.update', $laundry) }}" method="POST" class="d-flex flex-wrap gap-2 align-items-center">
                                @csrf
                                @method('PATCH')
                                <select name="booking_id" class="form-select form-select-sm w-auto" required>
                                    <option value="">Select Booking...</option>
                                    @foreach($customerBookings as $cb)
                                        <option value="{{ $cb->id }}">
                                            Room {{ $cb->room->room_number }} — {{ $cb->booking_number }} ({{ ucfirst(str_replace('_', ' ', $cb->status)) }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold">
                                    <i class="fas fa-plus-circle me-1"></i> Attach to Booking &amp; Update Bill
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <form action="{{ route('laundry.updateStatus', $laundry) }}" method="POST"
                            class="d-flex gap-2 align-items-center">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select w-auto">
                                <option value="pending" {{ $laundry->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $laundry->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="done" {{ $laundry->status == 'done' ? 'selected' : '' }}>Done / Ready</option>
                                <option value="delivered" {{ $laundry->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $laundry->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charges Summary -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-success text-white">Billing Information</div>
                <div class="card-body">
                    <h4 class="text-center text-success mb-3">GH₵{{ number_format($laundry->total_amount, 2) }}</h4>
                    @if($laundry->booking)
                        <div class="alert alert-info py-2 small mb-2">
                            <i class="fas fa-info-circle"></i> This charge is linked to Room {{ $laundry->booking->room->room_number }} and automatically syncs with the guest's bill.
                        </div>
                        @if($laundry->booking->bill)
                            <a href="{{ route('bills.show', $laundry->booking->bill) }}" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-file-invoice me-1"></i> View Updated Bill ({{ $laundry->booking->bill->bill_number }})
                            </a>
                        @endif
                    @else
                        <div class="alert alert-warning py-2 small mb-0">
                            <i class="fas fa-exclamation-triangle"></i> Walk-in order. Link it to a booking or collect payment directly.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection