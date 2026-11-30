@extends('layouts.app')

@section('title', 'Add Food Menu Item')
@section('page_title', 'Add Food Menu Item')

@section('content')
    <div class="card shadow-sm col-lg-8 mx-auto">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-utensils me-2 text-primary"></i>New Food Menu Item</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('food-menu.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Item Name *</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="e.g. Jollof Rice with Fried Chicken" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label fw-bold">Category</label>
                        <input type="text" name="category" id="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category') }}" placeholder="e.g. Main Course, Breakfast, Dessert, Drinks" list="categoryList">
                        <datalist id="categoryList">
                            <option value="Breakfast">
                            <option value="Main Course">
                            <option value="Soups & Stews">
                            <option value="Snacks & Appetizers">
                            <option value="Dessert">
                            <option value="Beverages">
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">
                            @endforeach
                        </datalist>
                        <small class="text-muted">Type or select a category for organization.</small>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label fw-bold">Price (GH₵) *</label>
                        <div class="input-group">
                            <span class="input-group-text">GH₵</span>
                            <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" step="0.01" min="0" value="{{ old('price', '0.00') }}" required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-bold">Description (Optional)</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Brief details or ingredients...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold" for="is_active">Available for Order</label>
                    </div>
                    <small class="text-muted">Inactive items will not appear in the order selection list.</small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('food-menu.index') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Save Menu Item</button>
                </div>
            </form>
        </div>
    </div>
@endsection
