@extends('layouts.admin')

@section('title', $medicine->exists ? 'Edit Medicine' : 'Add Medicine')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">{{ $medicine->exists ? 'Edit Medicine' : 'Add New Medicine' }}</h1>
            <p class="small text-muted mb-0">Enter medicine composition, manufacturer, pricing, and availability status.</p>
        </div>
        <a href="{{ route('admin.medicines.index') }}" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Medicines
        </a>
    </div>

    <div class="cc-card p-4">
        <form method="POST"
              action="{{ $medicine->exists ? route('admin.medicines.update', $medicine) : route('admin.medicines.store') }}">
            @csrf
            @if($medicine->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="medicine_name" class="form-label small fw-semibold">Medicine Name *</label>
                    <input type="text" id="medicine_name" name="medicine_name" class="form-control" required
                           value="{{ old('medicine_name', $medicine->medicine_name) }}" placeholder="e.g., Dolo 650 Tablet">
                </div>
                <div class="col-md-6">
                    <label for="generic_name" class="form-label small fw-semibold">Generic Name *</label>
                    <input type="text" id="generic_name" name="generic_name" class="form-control" required
                           value="{{ old('generic_name', $medicine->generic_name) }}" placeholder="e.g., Paracetamol IP 650 mg">
                </div>
                <div class="col-md-4">
                    <label for="category_id" class="form-label small fw-semibold">Category *</label>
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $medicine->category_id) === (string) $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="new_category_name" class="form-label small fw-semibold">Or Create New Category (Optional)</label>
                    <input type="text" id="new_category_name" name="new_category_name" class="form-control"
                           value="{{ old('new_category_name') }}" placeholder="Type new category name">
                </div>
                <div class="col-md-4">
                    <label for="manufacturer" class="form-label small fw-semibold">Manufacturer *</label>
                    <input type="text" id="manufacturer" name="manufacturer" class="form-control" required
                           value="{{ old('manufacturer', $medicine->manufacturer) }}" placeholder="e.g., Micro Labs Ltd">
                </div>
                <div class="col-md-4">
                    <label for="pack_size" class="form-label small fw-semibold">Pack Size (Optional)</label>
                    <input type="text" id="pack_size" name="pack_size" class="form-control"
                           value="{{ old('pack_size', $medicine->pack_size) }}" placeholder="e.g., Strip of 15 Tablets">
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label small fw-semibold">Price MRP (₹) *</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" class="form-control" required
                           value="{{ old('price', $medicine->price) }}">
                </div>
                <div class="col-md-2">
                    <label for="stock_quantity" class="form-label small fw-semibold">Stock Qty (Internal)</label>
                    <input type="number" min="0" id="stock_quantity" name="stock_quantity" class="form-control"
                           value="{{ old('stock_quantity', $medicine->stock_quantity) }}">
                </div>
                <div class="col-md-3">
                    <label for="availability_status" class="form-label small fw-semibold">Availability Status *</label>
                    <select id="availability_status" name="availability_status" class="form-select" required>
                        <option value="available" @selected(old('availability_status', $medicine->availability_status) === 'available')>Available</option>
                        <option value="out_of_stock" @selected(old('availability_status', $medicine->availability_status) === 'out_of_stock')>Out of Stock</option>
                    </select>
                </div>

                <div class="col-12 pt-2">
                    <div class="p-3 bg-light border rounded">
                        <div class="small fw-semibold text-secondary mb-2">
                            Optional Hospital Pharmacy Fields (PTR &amp; PTC)
                            @if(! $storeProfile?->is_hospital_pharmacy)
                                <span class="text-muted fw-normal">— currently hidden on the public website (Retail mode active).</span>
                            @else
                                <span class="text-success fw-normal">— currently visible on the public website (Hospital mode active).</span>
                            @endif
                        </div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="ptr" class="form-label small fw-semibold">PTR (₹ Optional)</label>
                                <input type="number" step="0.01" min="0" id="ptr" name="ptr" class="form-control"
                                       value="{{ old('ptr', $medicine->ptr) }}">
                            </div>
                            <div class="col-md-3">
                                <label for="ptc" class="form-label small fw-semibold">PTC (₹ Optional)</label>
                                <input type="number" step="0.01" min="0" id="ptc" name="ptc" class="form-control"
                                       value="{{ old('ptc', $medicine->ptc) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cc-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $medicine->exists ? 'Update Medicine' : 'Save Medicine' }}
                </button>
                <a href="{{ route('admin.medicines.index') }}" class="btn btn-cc-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
