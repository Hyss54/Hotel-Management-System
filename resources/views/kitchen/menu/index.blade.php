@extends('layouts.app')

@section('title', 'Kitchen Food Menu')
@section('page_title', 'Kitchen Food Menu')

@section('content')
    @if(isset($pendingRequests) && $pendingRequests->count() > 0)
        <div class="alert alert-warning border-warning d-flex align-items-center justify-content-between mb-4 shadow-sm">
            <div>
                <i class="fas fa-clock fa-lg me-2 text-warning"></i>
                <strong>Pending Admin Approvals:</strong> There {{ $pendingRequests->count() === 1 ? 'is' : 'are' }} <strong>{{ $pendingRequests->count() }}</strong> food menu modification request(s) awaiting Admin approval.
            </div>
            @can('approve-item-modifications')
                <a href="{{ route('approvals.index', ['type' => 'food']) }}" class="btn btn-sm btn-warning fw-bold">Review Requests</a>
            @endcan
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-8">
            <form method="GET" action="{{ route('food-menu.index') }}" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search menu item or category..." value="{{ request('search') }}">
                @if(count($categories) > 0)
                    <select name="category" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                @endif
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search"></i>
                </button>
                @if(request('search') || request('category'))
                    <a href="{{ route('food-menu.index') }}" class="btn btn-outline-secondary" title="Clear Filter">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </form>
        </div>
        <div class="col-md-4 text-end">
            @can('manage-food-menu')
                <a href="{{ route('food-menu.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Menu Item
                </a>
            @endcan
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-utensils me-2 text-warning"></i>Food Menu Items</h5>
            <span class="badge bg-secondary">{{ $items->total() }} Item(s)</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Item Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Price (GH₵)</th>
                            <th>Availability</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>
                                    <strong class="fs-6">{{ $item->name }}</strong>
                                </td>
                                <td>
                                    @if($item->category)
                                        <span class="badge bg-light text-dark border">{{ $item->category }}</span>
                                    @else
                                        <span class="text-muted small">General</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ Str::limit($item->description, 60) ?: '—' }}</small>
                                </td>
                                <td>
                                    <strong class="text-success">GH₵{{ number_format($item->price, 2) }}</strong>
                                </td>
                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success rounded-pill"><i class="fas fa-check-circle me-1"></i>Available</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill"><i class="fas fa-times-circle me-1"></i>Unavailable</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        @if(auth()->user()->canPerformAction('edit-food-menu', 'manage-food-menu'))
                                            <a href="{{ route('food-menu.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit Item">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif
                                        @if(auth()->user()->canPerformAction('delete-food-menu', 'manage-food-menu'))
                                            <form action="{{ route('food-menu.destroy', $item) }}" method="POST" class="d-inline" data-confirm="Are you sure you want to delete '{{ $item->name }}' from the food menu?" data-confirm-title="Delete Menu Item" data-confirm-btn="Yes, Delete Item">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Item">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="fas fa-utensils fa-2x mb-2 text-secondary"></i>
                                    <p class="mb-0">No food menu items found.</p>
                                    @can('manage-food-menu')
                                        <a href="{{ route('food-menu.create') }}" class="btn btn-sm btn-primary mt-2">Add First Menu Item</a>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($items->hasPages())
            <div class="card-footer bg-white">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
