@extends('layouts.app')

@section('title', 'Add Kitchen Order')
@section('page_title', 'New Kitchen Order')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-utensils text-primary me-2"></i>New Kitchen Order</h5>
            @can('view-food-menu')
                <a href="{{ route('food-menu.index') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                    <i class="fas fa-book-open me-1"></i> View Food Menu
                </a>
            @endcan
        </div>
        <div class="card-body">
            <form action="{{ route('kitchen.store') }}" method="POST" id="kitchenForm">
                @csrf

                <div class="row mb-4">

                    {{-- ── Customer Type Toggle ──────────────────────── --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Customer Type</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="customer_type" id="type_existing"
                                    value="existing" checked>
                                <label class="form-check-label" for="type_existing">
                                    <i class="fas fa-user-check text-primary me-1"></i> Registered Guest
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="customer_type" id="type_walkin"
                                    value="walkin">
                                <label class="form-check-label" for="type_walkin">
                                    <i class="fas fa-walking text-success me-1"></i> Walk-in Guest (Quick Sale)
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- ── Existing Customer ───────────────────────────── --}}
                    <div id="existing_customer_section" class="col-md-6 mb-3">
                        <label class="form-label">Guest / Customer *</label>
                        <select name="customer_id" id="customer_id" class="form-select" data-sync-booking="true">
                            <option value="">Select Guest...</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id || ($selectedBooking && $selectedBooking->customer_id == $customer->id) ? 'selected' : '' }}>
                                    {{ $customer->name }} {{ $customer->phone ? '— ' . $customer->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ── Walk-in Guest ──────────────────────────────── --}}
                    <div id="walkin_section" class="col-md-6 mb-3" style="display:none;">
                        <label class="form-label">Walk-in Name *</label>
                        <input type="text" name="walk_in_name" id="walk_in_name" class="form-control"
                            placeholder="e.g. John (table 3)" autocomplete="off">
                        <div class="mt-2">
                            <label class="form-label text-muted small">Phone (optional)</label>
                            <input type="tel" name="walk_in_phone"
                                class="form-control form-control-sm @error('walk_in_phone') is-invalid @enderror"
                                value="{{ old('walk_in_phone') }}"
                                minlength="10" maxlength="20"
                                pattern="\+?(?:[ \-]*\d){10,15}[ \-]*"
                                title="Enter 10 to 15 digits (optional leading +)"
                                placeholder="+233... (10–15 digits)">
                            @error('walk_in_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Assign to Booking (Optional)</label>
                        <select name="booking_id" id="booking_id" class="form-select">
                            <option value="">Walk-in / No Booking</option>
                            @foreach($bookings as $b)
                                <option value="{{ $b->id }}" data-customer="{{ $b->customer_id }}" {{ old('booking_id') == $b->id || ($selectedBooking && $selectedBooking->id == $b->id) ? 'selected' : '' }}>
                                    Room {{ $b->room->room_number }} - {{ $b->customer->name }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Will be added to their final bill at checkout.</small>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label d-flex justify-content-between align-items-center">
                            <span class="fw-bold"><i class="fas fa-list me-1"></i> Order Items *</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </label>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle" id="itemsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Select Food Menu Item *</th>
                                        <th width="15%">Quantity *</th>
                                        <th width="20%">Unit Price (GH₵) *</th>
                                        <th width="20%">Notes</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select name="items[0][food_item_id]" class="form-select form-select-sm food-select mb-1" required>
                                                <option value="">Choose Food Item...</option>
                                                @php
                                                    $groupedItems = $foodItems->groupBy('category');
                                                @endphp
                                                @foreach($groupedItems as $category => $grpItems)
                                                    <optgroup label="{{ $category ?: 'General' }}">
                                                        @foreach($grpItems as $fi)
                                                            <option value="{{ $fi->id }}" data-price="{{ $fi->price }}" data-name="{{ $fi->name }}">
                                                                {{ $fi->name }} (GH₵{{ number_format($fi->price, 2) }})
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                                <option value="custom" data-price="0.00">+ Custom / Other Item...</option>
                                            </select>
                                            <input type="text" name="items[0][item_name]" class="form-control form-control-sm item-name-input d-none" placeholder="Enter custom item name">
                                        </td>
                                        <td>
                                            <input type="number" name="items[0][quantity]"
                                                class="form-control form-control-sm quantity-input" min="1" value="1"
                                                required>
                                        </td>
                                        <td>
                                            <input type="number" name="items[0][unit_price]"
                                                class="form-control form-control-sm price-input" step="0.01" min="0"
                                                value="0.00" required>
                                        </td>
                                        <td>
                                            <input type="text" name="items[0][notes]" class="form-control form-control-sm" placeholder="Extra spicy, no onions...">
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-item"
                                                disabled><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">Total Amount Estimated:</th>
                                        <th colspan="3">
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">GH₵</span>
                                                <input type="text" id="totalAmount"
                                                    class="form-control form-control-sm bg-white fw-bold text-success" readonly value="0.00">
                                            </div>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-utensils me-1"></i> Submit Order</button>
                        <a href="{{ route('kitchen.index') }}" class="btn btn-light ms-2">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            let itemIndex = 1;

            // ── Walk-in / Existing toggle ─────────────────────────────────
            const typeRadios  = document.querySelectorAll('input[name="customer_type"]');
            const existingDiv = document.getElementById('existing_customer_section');
            const walkinDiv   = document.getElementById('walkin_section');
            const customerSel = document.getElementById('customer_id');
            const walkinName  = document.getElementById('walk_in_name');

            function applyCustomerTypeToggle() {
                const isWalkin = document.getElementById('type_walkin').checked;
                existingDiv.style.display = isWalkin ? 'none' : '';
                walkinDiv.style.display   = isWalkin ? '' : 'none';
                customerSel.required      = !isWalkin;
                walkinName.required       =  isWalkin;
            }

            typeRadios.forEach(r => r.addEventListener('change', applyCustomerTypeToggle));
            applyCustomerTypeToggle(); // run on load

            function calculateTotal() {
                let total = 0;
                document.querySelectorAll('#itemsTable tbody tr').forEach(row => {
                    const qty = parseFloat(row.querySelector('.quantity-input').value) || 0;
                    const price = parseFloat(row.querySelector('.price-input').value) || 0;
                    total += (qty * price);
                });
                document.getElementById('totalAmount').value = total.toFixed(2);
            }

            function handleFoodSelectChange(selectElem) {
                const row = selectElem.closest('tr');
                const selectedOpt = selectElem.options[selectElem.selectedIndex];
                const priceInput = row.querySelector('.price-input');
                const itemNameInput = row.querySelector('.item-name-input');

                if (selectElem.value === 'custom') {
                    itemNameInput.classList.remove('d-none');
                    itemNameInput.required = true;
                    itemNameInput.value = '';
                    itemNameInput.focus();
                    priceInput.value = '0.00';
                } else if (selectElem.value !== '') {
                    itemNameInput.classList.add('d-none');
                    itemNameInput.required = false;
                    const itemName = selectedOpt.getAttribute('data-name') || '';
                    const itemPrice = selectedOpt.getAttribute('data-price') || '0.00';
                    itemNameInput.value = itemName;
                    priceInput.value = parseFloat(itemPrice).toFixed(2);
                } else {
                    itemNameInput.classList.add('d-none');
                    itemNameInput.required = false;
                    itemNameInput.value = '';
                    priceInput.value = '0.00';
                }

                calculateTotal();
            }

            document.getElementById('addItemBtn').addEventListener('click', function () {
                const tbody = document.querySelector('#itemsTable tbody');
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>
                        <select name="items[${itemIndex}][food_item_id]" class="form-select form-select-sm food-select mb-1" required>
                            <option value="">Choose Food Item...</option>
                            @php
                                $groupedItems = $foodItems->groupBy('category');
                            @endphp
                            @foreach($groupedItems as $category => $grpItems)
                                <optgroup label="{{ $category ?: 'General' }}">
                                    @foreach($grpItems as $fi)
                                        <option value="{{ $fi->id }}" data-price="{{ $fi->price }}" data-name="{{ $fi->name }}">
                                            {{ $fi->name }} (GH₵{{ number_format($fi->price, 2) }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                            <option value="custom" data-price="0.00">+ Custom / Other Item...</option>
                        </select>
                        <input type="text" name="items[${itemIndex}][item_name]" class="form-control form-control-sm item-name-input d-none" placeholder="Enter custom item name">
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm quantity-input" min="1" value="1" required>
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][unit_price]" class="form-control form-control-sm price-input" step="0.01" min="0" value="0.00" required>
                    </td>
                    <td>
                        <input type="text" name="items[${itemIndex}][notes]" class="form-control form-control-sm" placeholder="Extra spicy, no onions...">
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-item"><i class="fas fa-times"></i></button>
                    </td>
                `;
                tbody.appendChild(tr);
                itemIndex++;

                // Enable or disable remove buttons
                const rows = document.querySelectorAll('#itemsTable tbody tr');
                rows.forEach(row => {
                    row.querySelector('.remove-item').disabled = rows.length === 1;
                });

                calculateTotal();
            });

            document.getElementById('itemsTable').addEventListener('change', function (e) {
                if (e.target.classList.contains('food-select')) {
                    handleFoodSelectChange(e.target);
                }
            });

            document.getElementById('itemsTable').addEventListener('click', function (e) {
                if (e.target.closest('.remove-item')) {
                    const rows = document.querySelectorAll('#itemsTable tbody tr');
                    if (rows.length > 1) {
                        e.target.closest('tr').remove();
                        calculateTotal();
                    }
                    const remainingRows = document.querySelectorAll('#itemsTable tbody tr');
                    remainingRows.forEach(row => {
                        row.querySelector('.remove-item').disabled = remainingRows.length === 1;
                    });
                }
            });

            document.getElementById('itemsTable').addEventListener('input', function (e) {
                if (e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
                    calculateTotal();
                }
            });

            // Sync Customer dropdown when Booking is selected
            const bookingSelect = document.getElementById('booking_id');
            const customerSelect = document.getElementById('customer_id');

            if (bookingSelect && customerSelect) {
                bookingSelect.addEventListener('change', function () {
                    const selectedOption = this.options[this.selectedIndex];
                    const customerId = selectedOption.getAttribute('data-customer');
                    if (customerId) {
                        customerSelect.value = customerId;
                    }
                });
            }
        });
    </script>
@endpush