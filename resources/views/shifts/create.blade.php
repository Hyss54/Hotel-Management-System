@extends('layouts.app')

@section('title', 'Start New Shift')
@section('page_title', 'Front Desk Shift Initiation')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        @if(isset($lastShift) && $lastShift->handover_notes)
            <div class="alert alert-info border-0 shadow-sm mb-4">
                <div class="d-flex align-items-start">
                    <i class="fas fa-clipboard-list fa-2x me-3 text-info"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Previous Shift Handover Notes</h6>
                        <p class="mb-1 small">{{ $lastShift->handover_notes }}</p>
                        <small class="text-muted">Left by <strong>{{ $lastShift->user->name }}</strong> on {{ $lastShift->closed_at->format('M d, Y h:i A') }}</small>
                    </div>
                </div>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-cash-register me-2 text-primary"></i> Open Shift & Cash Drawer</h5>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-4">
                    Please declare your initial starting cash float. All payments collected by you during this session will be tied directly to this shift for audit and balancing.
                </p>

                <form action="{{ route('shifts.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="shift_name" class="form-label fw-semibold">Shift Name / Period <span class="text-danger">*</span></label>
                        <select name="shift_name" id="shift_name" class="form-select @error('shift_name') is-invalid @enderror" required>
                            <option value="Morning Shift (07:00 - 15:00)">Morning Shift (07:00 - 15:00)</option>
                            <option value="Evening Shift (15:00 - 23:00)">Evening Shift (15:00 - 23:00)</option>
                            <option value="Night Audit Shift (23:00 - 07:00)">Night Audit Shift (23:00 - 07:00)</option>
                            <option value="Custom Shift">Custom Shift</option>
                        </select>
                        @error('shift_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="opening_float" class="form-label fw-semibold">Opening Cash Float (GH₵) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold">GH₵</span>
                            <input type="number" step="0.01" min="0" name="opening_float" id="opening_float" 
                                class="form-control @error('opening_float') is-invalid @enderror" 
                                value="{{ old('opening_float', '0.00') }}" placeholder="0.00" required>
                        </div>
                        <small class="text-muted">Physical cash available in the drawer prior to transactions.</small>
                        @error('opening_float')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-semibold">
                            <i class="fas fa-door-open me-2"></i> Open Shift & Begin Register
                        </button>
                        <a href="{{ route('frontdesk.index') }}" class="btn btn-light py-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
