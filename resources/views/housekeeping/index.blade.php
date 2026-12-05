@extends('layouts.app')

@section('title', 'Housekeeping')
@section('page_title', 'Housekeeping Management')

@section('content')
    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold">Housekeeping Tasks</h6>
            @can('manage-housekeeping-tasks')
            <a href="{{ route('housekeeping.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Schedule Cleaning
            </a>
            @endcan
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('housekeeping.index') }}" class="row g-2 mb-3">
                <div class="col-12 col-sm-6 col-md-3">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress
                        </option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <select name="room_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Rooms</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ request('room_id') == $room->id ? 'selected' : '' }}>
                                Room {{ $room->room_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Room</th>
                            <th>Task Type</th>
                            <th>Assigned To</th>
                            <th>Status</th>
                            <th>Scheduled</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td><strong>Room {{ $task->room->room_number }}</strong></td>
                                <td>{{ $task->task_type }}</td>
                                <td>{{ $task->assignee ? $task->assignee->name : 'Unassigned' }}</td>
                                <td>
                                    @can('update-housekeeping-status')
                                    <form action="{{ route('housekeeping.updateStatus', $task) }}" method="POST"
                                        class="d-inline-block">
                                        @csrf @method('PATCH')
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto"
                                            onchange="this.form.submit()">
                                            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending
                                            </option>
                                            <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In
                                                Progress</option>
                                            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>
                                                Completed</option>
                                        </select>
                                    </form>
                                    @else
                                        <span class="badge {{ $task->status == 'pending' ? 'bg-warning' : ($task->status == 'in_progress' ? 'bg-primary' : 'bg-success') }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                                    @endcan
                                </td>
                                <td>{{ $task->created_at->format('M d, H:i') }}</td>
                                <td class="text-end">
                                    @if(auth()->user()->canPerformAction('edit-housekeeping-tasks', 'manage-housekeeping-tasks'))
                                    <a href="{{ route('housekeeping.edit', $task) }}" class="btn btn-sm btn-outline-primary"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endif
                                    @if(auth()->user()->canPerformAction('delete-housekeeping-tasks', 'manage-housekeeping-tasks'))
                                    <form action="{{ route('housekeeping.destroy', $task) }}" method="POST"
                                        class="d-inline-block"
                                        data-confirm="Are you sure you want to delete this task?" data-confirm-title="Delete Task" data-confirm-btn="Yes, Delete Task">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No housekeeping tasks found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $tasks->links() }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold"><i class="fas fa-boxes me-2 text-primary"></i> Linen &amp; Laundry Management</h5>
                <small class="text-muted">Pick clean laundered items needed for daily room cleaning — quantities picked are automatically deducted from available stock.</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if($laundryItems->isNotEmpty())
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStockGeneralModal">
                        <i class="fas fa-plus-circle me-1"></i> Add Stock
                    </button>
                @endif
                <a href="{{ route('inventory-sync.request-report') }}" class="btn btn-sm btn-outline-info">
                    <i class="fas fa-file-alt me-1"></i> Linen Report
                </a>
                @can('view-laundry-items')
                    <a href="{{ route('laundry-items.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-tshirt me-1"></i> Laundry Store
                    </a>
                @endcan
            </div>
        </div>
        <div class="card-body">
            @php
                $isAdminUser = auth()->user()->hasRole('admin');
            @endphp

            @if(isset($pendingRestocks) && $pendingRestocks->count() > 0)
                <div class="alert alert-warning border-warning mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <i class="fas fa-clock me-1"></i>
                            <strong>Pending Stock Additions ({{ $pendingRestocks->count() }}):</strong>
                            <span class="small">New stock added by staff requires Admin approval before taking effect.</span>
                        </div>
                        @can('approve-item-modifications')
                            <a href="{{ route('approvals.index', ['type' => 'laundry']) }}" class="btn btn-sm btn-dark">
                                Review in Approvals
                            </a>
                        @endcan
                    </div>
                    <div class="table-responsive bg-white rounded border">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Qty to Add</th>
                                    <th>Requested By</th>
                                    <th>Notes</th>
                                    <th>Date</th>
                                    <th class="text-end">Status / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingRestocks as $restock)
                                    <tr>
                                        <td><strong>{{ $restock->item->name ?? 'N/A' }}</strong></td>
                                        <td><span class="badge bg-primary">+{{ $restock->quantity }} {{ $restock->item->unit ?? 'pcs' }}</span></td>
                                        <td class="small">{{ $restock->creator->name ?? 'Staff' }}</td>
                                        <td class="small text-muted">{{ $restock->notes ?: '—' }}</td>
                                        <td class="small">{{ $restock->created_at->format('M d, H:i') }}</td>
                                        <td class="text-end">
                                            @if($isAdminUser)
                                                <div class="btn-group btn-group-sm">
                                                    <form action="{{ route('inventory-sync.approve-request', $restock) }}" method="POST" class="d-inline"
                                                        data-confirm="Approve adding {{ $restock->quantity }} {{ $restock->item->unit ?? 'pcs' }} to {{ $restock->item->name ?? 'item' }}?"
                                                        data-confirm-title="Approve Stock Addition" data-confirm-btn="Yes, Approve">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectPendingRestockModal{{ $restock->id }}">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                </div>
                                            @else
                                                <span class="badge bg-warning text-dark">Awaiting Admin Approval</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- Summary Strip --}}
            <div class="row g-2 mb-4">
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light text-center h-100">
                        <div class="text-uppercase text-muted small fw-bold">Available Clean Stock</div>
                        <div class="fs-4 fw-bold text-success">{{ $linenSummary['available'] ?? 0 }}</div>
                        <div class="small text-muted">Ready after laundering</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light text-center h-100">
                        <div class="text-uppercase text-muted small fw-bold">In Use (Housekeeping)</div>
                        <div class="fs-4 fw-bold text-info">{{ $linenSummary['in_use'] ?? 0 }}</div>
                        <div class="small text-muted">Currently in rooms / shift</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light text-center h-100">
                        <div class="text-uppercase text-muted small fw-bold">In Laundry (Dirty)</div>
                        <div class="fs-4 fw-bold text-warning">{{ $linenSummary['dirty'] ?? 0 }}</div>
                        <div class="small text-muted">Awaiting washing</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="border rounded p-3 bg-light text-center h-100">
                        <div class="text-uppercase text-muted small fw-bold">Picked Today</div>
                        <div class="fs-4 fw-bold text-primary">{{ $linenSummary['picked_today'] ?? 0 }}</div>
                        <div class="small text-muted">{{ today()->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>

            {{-- Daily Linen Pickup Form --}}
            <form action="{{ route('inventory-sync.issue-daily') }}" method="POST" id="dailyLinenForm">
                @csrf
                <div class="row g-2 align-items-end mb-3 p-3 rounded bg-light border">
                    <div class="col-12 col-sm-6 col-md-3">
                        <label for="issue_date" class="form-label small fw-semibold mb-1">Date Needed *</label>
                        <input type="date" id="issue_date" name="issue_date" class="form-control form-control-sm"
                            value="{{ old('issue_date', today()->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <label for="issue_room_id" class="form-label small fw-semibold mb-1">Room / Assignment (Optional)</label>
                        <select id="issue_room_id" name="room_id" class="form-select form-select-sm">
                            <option value="">General Daily Cleaning (All Rooms)</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                    Room {{ $room->room_number }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-5">
                        <label for="issue_notes" class="form-label small fw-semibold mb-1">Notes (Optional)</label>
                        <input type="text" id="issue_notes" name="notes" class="form-control form-control-sm"
                            value="{{ old('notes') }}" placeholder="e.g. Morning cleaning shift, Floor 2 refresh">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Linen / Guest Item</th>
                                <th class="text-center">Total Stock</th>
                                <th class="text-center">Available (Clean)</th>
                                <th class="text-center">In Use</th>
                                <th class="text-center">Dirty (Laundry)</th>
                                <th style="width: 170px;">Pick Qty for Day</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laundryItems as $item)
                                <tr class="{{ $item->isLowStock() ? 'table-warning' : '' }}">
                                    <td>
                                        <strong>{{ $item->name }}</strong>
                                        @if($item->description)
                                            <div class="small text-muted">{{ $item->description }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">{{ $item->total_stock }} {{ $item->unit }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $item->stock_quantity <= 0 ? 'bg-danger' : ($item->isLowStock() ? 'bg-warning text-dark' : 'bg-success') }}">
                                            {{ $item->stock_quantity }} {{ $item->unit }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info">{{ $item->in_housekeeping_quantity }} {{ $item->unit }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $item->dirty_quantity > 0 ? 'bg-warning text-dark' : 'bg-light text-dark border' }}">
                                            {{ $item->dirty_quantity }} {{ $item->unit }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number"
                                                name="quantities[{{ $item->id }}]"
                                                class="form-control form-control-sm text-center daily-qty-input"
                                                value="{{ old('quantities.' . $item->id, 0) }}"
                                                min="0"
                                                max="{{ $item->stock_quantity }}"
                                                aria-label="Quantity of {{ $item->name }} to pick for day"
                                                {{ $item->stock_quantity <= 0 ? 'disabled' : '' }}>
                                            <span class="input-group-text">{{ $item->unit }}</span>
                                        </div>
                                        @if($item->stock_quantity <= 0)
                                            <div class="text-danger small mt-1" style="font-size: 0.72rem;">Out of clean stock</div>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <button type="button"
                                                class="btn btn-outline-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#addStockModal{{ $item->id }}"
                                                title="Add new stock to {{ $item->name }}">
                                                <i class="fas fa-plus-circle me-1"></i> Add Stock
                                            </button>
                                            <button type="button"
                                                class="btn btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#sendDirtyModal{{ $item->id }}"
                                                {{ $item->in_housekeeping_quantity <= 0 ? 'disabled' : '' }}
                                                title="Return used/dirty or unused items to Laundry">
                                                <i class="fas fa-undo-alt me-1"></i> Return
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        No active linen items found. Add items in Laundry Inventory to get started.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($laundryItems->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mt-3 pt-3 border-top">
                        <div class="small text-muted">
                            Total pieces selected for pickup: <strong id="dailySelectedTotal" class="text-dark">0</strong>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm px-3 fw-semibold">
                            <i class="fas fa-check-circle me-1"></i> Pick Selected Items &amp; Deduct Stock
                        </button>
                    </div>
                @endif
            </form>

            {{-- Add Stock General Modal (placed outside Daily Pickup form to prevent nested forms) --}}
            @if($laundryItems->isNotEmpty())
                <div class="modal fade" id="addStockGeneralModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <form action="{{ route('inventory-sync.restock') }}" method="POST">
                                @csrf
                                <div class="modal-header text-dark">
                                    <h6 class="modal-title"><i class="fas fa-plus-circle text-primary me-1"></i> Add Stock to Existing Item</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-dark text-start">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Linen / Guest Item *</label>
                                        <select name="laundry_item_id" class="form-select form-select-sm" required>
                                            @foreach($laundryItems as $stockItem)
                                                <option value="{{ $stockItem->id }}">
                                                    {{ $stockItem->name }} (Available: {{ $stockItem->stock_quantity }} {{ $stockItem->unit }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Quantity to Add *</label>
                                        <input type="number" name="quantity" class="form-control form-control-sm" value="1" min="1" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Notes (Optional)</label>
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. New stock purchase">
                                    </div>
                                    @if(!$isAdminUser)
                                        <div class="alert alert-info py-2 px-2 small mb-0">
                                            <i class="fas fa-info-circle me-1"></i> Requires Admin approval before stock is updated.
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        {{ $isAdminUser ? 'Add Stock' : 'Submit for Admin Approval' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Per-Item Add Stock & Return Modals (placed outside Daily Pickup form to prevent nested forms) --}}
            @foreach($laundryItems as $item)
                <div class="modal fade" id="addStockModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <form action="{{ route('inventory-sync.restock') }}" method="POST">
                                @csrf
                                <input type="hidden" name="laundry_item_id" value="{{ $item->id }}">
                                <div class="modal-header text-dark">
                                    <h6 class="modal-title"><i class="fas fa-plus-circle text-primary me-1"></i> Add Stock: {{ $item->name }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-dark text-start">
                                    <p class="small text-muted mb-2">
                                        Current Available Stock: <strong>{{ $item->stock_quantity }} {{ $item->unit }}</strong>
                                    </p>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Quantity to Add *</label>
                                        <input type="number" name="quantity" class="form-control form-control-sm" value="1" min="1" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label small fw-semibold">Notes (Optional)</label>
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. New purchase / Restock">
                                    </div>
                                    @if(!$isAdminUser)
                                        <div class="alert alert-info py-2 px-2 small mb-0">
                                            <i class="fas fa-info-circle me-1"></i> Requires Admin approval before taking effect.
                                        </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        {{ $isAdminUser ? 'Add Stock' : 'Submit for Admin Approval' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="sendDirtyModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <form action="{{ route('inventory-sync.collect-dirty') }}" method="POST">
                                @csrf
                                <input type="hidden" name="laundry_item_id" value="{{ $item->id }}">
                                <div class="modal-header text-dark">
                                    <h6 class="modal-title">Return: {{ $item->name }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-dark text-start">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Quantity to Return</label>
                                        <input type="number" name="quantity" class="form-control form-control-sm"
                                            value="{{ min(1, $item->in_housekeeping_quantity) }}"
                                            max="{{ $item->in_housekeeping_quantity }}"
                                            min="1" required>
                                        <div class="form-text small">Available in Housekeeping: {{ $item->in_housekeeping_quantity }} {{ $item->unit }}</div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Condition</label>
                                        <select name="return_condition" class="form-select form-select-sm" required>
                                            <option value="dirty" selected>Dirty / Used — Needs Laundering</option>
                                            <option value="clean">Unused Clean — Return to Stock</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Room (Optional)</label>
                                        <select name="room_id" class="form-select form-select-sm">
                                            <option value="">General / Multiple Rooms</option>
                                            @foreach($rooms as $room)
                                                <option value="{{ $room->id }}">Room {{ $room->room_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small fw-semibold">Notes (Optional)</label>
                                        <input type="text" name="notes" class="form-control form-control-sm" placeholder="e.g. Stripped after checkout">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-sm btn-warning" {{ $item->in_housekeeping_quantity <= 0 ? 'disabled' : '' }}>
                                        Send to Laundry
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach

            @if($isAdminUser && isset($pendingRestocks))
                @foreach($pendingRestocks as $restock)
                    <div class="modal fade" id="rejectPendingRestockModal{{ $restock->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <form action="{{ route('inventory-sync.deny-request', $restock) }}" method="POST">
                                    @csrf
                                    <div class="modal-header text-dark">
                                        <h6 class="modal-title text-danger">Reject Stock Addition</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-dark text-start">
                                        <p class="small mb-2">Reject adding <strong>+{{ $restock->quantity }} {{ $restock->item->unit ?? 'pcs' }}</strong> to <strong>{{ $restock->item->name ?? 'item' }}</strong>?</p>
                                        <label class="form-label small fw-semibold">Reason (Optional)</label>
                                        <input type="text" name="reason" class="form-control form-control-sm" placeholder="e.g. Incorrect quantity">
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

            {{-- Today's Pickups & Recent Activity --}}
            <div class="row g-3 mt-3 pt-3 border-top">
                <div class="col-lg-6">
                    <h6 class="mb-2 text-muted text-uppercase small fw-bold">Picked Today ({{ today()->format('M d, Y') }})</h6>
                    @if(isset($todayIssuedTransactions) && $todayIssuedTransactions->count() > 0)
                        <div class="table-responsive border rounded">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Room / Notes</th>
                                        <th>Picked By</th>
                                        <th>Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todayIssuedTransactions as $txn)
                                        <tr>
                                            <td><strong>{{ $txn->item->name ?? 'N/A' }}</strong></td>
                                            <td><span class="badge bg-primary">{{ $txn->quantity }} {{ $txn->item->unit ?? 'pcs' }}</span></td>
                                            <td class="small">
                                                {{ $txn->room ? 'Room ' . $txn->room->room_number : 'General' }}
                                                @if($txn->notes)
                                                    <span class="text-muted">• {{ \Illuminate\Support\Str::limit($txn->notes, 30) }}</span>
                                                @endif
                                            </td>
                                            <td class="small">{{ $txn->creator->name ?? 'Staff' }}</td>
                                            <td class="small text-muted">{{ $txn->created_at->format('H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted small mb-0">No linen items picked yet today.</p>
                    @endif
                </div>

                <div class="col-lg-6">
                    <h6 class="mb-2 text-muted text-uppercase small fw-bold">Recent Linen &amp; Laundry Activity</h6>
                    @if(isset($pendingRequests) && $pendingRequests->count() > 0)
                        <div class="table-responsive border rounded">
                            <table class="table table-sm mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingRequests as $req)
                                        @php
                                            $typeLabel = match($req->transaction_type) {
                                                'daily_issue' => 'Daily Pick',
                                                'clean_delivery' => 'Request',
                                                'dirty_collection' => ($req->return_condition === 'dirty' || str_starts_with((string) $req->notes, '[Dirty]')) ? 'Dirty Return' : 'Return',
                                                'wash_complete' => 'Washed',
                                                'restock' => 'Restock',
                                                default => ucfirst(str_replace('_', ' ', $req->transaction_type)),
                                            };
                                            $typeColor = match($req->transaction_type) {
                                                'daily_issue' => 'primary',
                                                'clean_delivery' => 'success',
                                                'dirty_collection' => 'warning text-dark',
                                                'wash_complete' => 'info',
                                                'restock' => 'secondary',
                                                default => 'secondary',
                                            };
                                        @endphp
                                        <tr>
                                            <td><span class="badge bg-{{ $typeColor }}">{{ $typeLabel }}</span></td>
                                            <td>{{ $req->item->name ?? 'N/A' }}</td>
                                            <td>{{ $req->quantity }}</td>
                                            <td>
                                                @if($req->status === 'pending')
                                                    <span class="badge bg-warning text-dark">Pending</span>
                                                @elseif(in_array($req->status, ['approved', 'completed']))
                                                    <span class="badge bg-success">{{ ucfirst($req->status) }}</span>
                                                @elseif($req->status === 'denied')
                                                    <span class="badge bg-danger">Denied</span>
                                                @endif
                                            </td>
                                            <td class="small">{{ $req->created_at->format('M d, H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted small mb-0">No recent linen activity.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.daily-qty-input');
        const totalEl = document.getElementById('dailySelectedTotal');

        function updateSelectedTotal() {
            if (!totalEl) return;
            let sum = 0;
            inputs.forEach(function (input) {
                const val = parseInt(input.value, 10);
                if (!isNaN(val) && val > 0) {
                    sum += val;
                }
            });
            totalEl.textContent = sum;
        }

        inputs.forEach(function (input) {
            input.addEventListener('input', updateSelectedTotal);
        });

        updateSelectedTotal();
    });
</script>
@endpush