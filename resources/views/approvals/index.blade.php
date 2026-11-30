@extends('layouts.app')

@section('title', 'Admin Item Approvals')
@section('page_title', 'Menu & Inventory Approvals')

@section('content')
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body p-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 mb-1 text-uppercase">Pending Approvals</h6>
                        <h3 class="mb-0 fw-bold">{{ $pendingCount }}</h3>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0"><i class="fas fa-tasks text-primary me-2"></i>Modification Requests</h5>

            <form method="GET" action="{{ route('approvals.index') }}" class="d-flex gap-2">
                <select name="type" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Types (Food & Bar)</option>
                    <option value="food" {{ request('type') == 'food' ? 'selected' : '' }}>Food Menu</option>
                    <option value="bar" {{ request('type') == 'bar' ? 'selected' : '' }}>Bar Inventory</option>
                </select>

                <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' || !request('status') ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Requested Date</th>
                            <th>Module</th>
                            <th>Action</th>
                            <th>Proposed Changes</th>
                            <th>Requested By</th>
                            <th>Status</th>
                            <th class="text-end">Admin Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $req)
                            <tr class="{{ $req->isPending() ? 'table-warning' : '' }}">
                                <td>
                                    <small>{{ $req->created_at->format('M d, Y H:i') }}</small>
                                </td>
                                <td>
                                    @if($req->item_type === 'food')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-utensils me-1"></i>Food Menu</span>
                                    @else
                                        <span class="badge bg-info text-dark"><i class="fas fa-glass-martini-alt me-1"></i>Bar Inventory</span>
                                    @endif
                                </td>
                                <td>
                                    @if($req->action === 'create')
                                        <span class="badge bg-success"><i class="fas fa-plus-circle me-1"></i>New Item</span>
                                    @elseif($req->action === 'update')
                                        <span class="badge bg-primary"><i class="fas fa-edit me-1"></i>Edit Item</span>
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-trash-alt me-1"></i>Delete Item</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small">
                                        @if(isset($req->payload['name']))
                                            <strong>Name:</strong> {{ $req->payload['name'] }}<br>
                                        @endif

                                        @if(isset($req->payload['price']))
                                            <strong>Price:</strong> GH₵{{ number_format($req->payload['price'], 2) }}<br>
                                        @endif

                                        @if(isset($req->payload['category']))
                                            <strong>Category:</strong> {{ $req->payload['category'] }}<br>
                                        @endif

                                        @if(isset($req->payload['stock_quantity']))
                                            <strong>Stock:</strong> {{ $req->payload['stock_quantity'] }} units<br>
                                        @endif

                                        @if(isset($req->payload['description']) && $req->payload['description'])
                                            <span class="text-muted"><em>{{ Str::limit($req->payload['description'], 50) }}</em></span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ $req->requester ? $req->requester->name : 'Staff' }}</strong>
                                </td>
                                <td>
                                    @if($req->isPending())
                                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Pending</span>
                                    @elseif($req->isApproved())
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Approved</span>
                                        @if($req->reviewer)
                                            <br><small class="text-muted">by {{ $req->reviewer->name }}</small>
                                        @endif
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Rejected</span>
                                        @if($req->rejection_reason)
                                            <br><small class="text-danger" title="{{ $req->rejection_reason }}">{{ Str::limit($req->rejection_reason, 25) }}</small>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-end">
                                    @if($req->isPending())
                                        <div class="btn-group">
                                            <form action="{{ route('approvals.approve', $req) }}" method="POST" class="d-inline" data-confirm="Are you sure you want to approve this {{ $req->item_type }} modification request?" data-confirm-title="Confirm Approval" data-confirm-btn="Yes, Approve Request">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="Approve Changes">
                                                    <i class="fas fa-check me-1"></i> Approve
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $req->id }}" title="Reject Changes">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </div>

                                        {{-- Reject Reason Modal --}}
                                        <div class="modal fade text-start" id="rejectModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <form action="{{ route('approvals.reject', $req) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-light">
                                                            <h5 class="modal-title text-danger"><i class="fas fa-times-circle me-1"></i> Reject Request</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-content border-0 p-3">
                                                            <label class="form-label fw-bold">Reason for Rejection (Optional):</label>
                                                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Explain why this request is being rejected..."></textarea>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-danger">Confirm Reject</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-check-double fa-2x mb-2 text-secondary"></i>
                                    <p class="mb-0">No item modification requests found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($requests->hasPages())
            <div class="card-footer bg-white">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
@endsection
