@extends('layouts.admin')

@section('title', $license->exists ? 'Edit Drug License' : 'Add Drug License')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">{{ $license->exists ? 'Edit Drug License' : 'Add Drug License' }}</h1>
            <p class="small text-muted mb-0">Enter statutory license details for public compliance display.</p>
        </div>
        <a href="{{ route('admin.licenses.index') }}" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Licenses
        </a>
    </div>

    <div class="cc-card p-4">
        <form method="POST"
              action="{{ $license->exists ? route('admin.licenses.update', $license) : route('admin.licenses.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($license->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="pharmacy_name" class="form-label small fw-semibold">Pharmacy Name *</label>
                    <input type="text" id="pharmacy_name" name="pharmacy_name" class="form-control" required
                           value="{{ old('pharmacy_name', $license->pharmacy_name) }}">
                </div>
                <div class="col-md-6">
                    <label for="license_holder_name" class="form-label small fw-semibold">License Holder Name *</label>
                    <input type="text" id="license_holder_name" name="license_holder_name" class="form-control" required
                           value="{{ old('license_holder_name', $license->license_holder_name) }}">
                </div>
                <div class="col-md-6">
                    <label for="license_number" class="form-label small fw-semibold">Drug License Number *</label>
                    <input type="text" id="license_number" name="license_number" class="form-control" required
                           value="{{ old('license_number', $license->license_number) }}">
                </div>
                <div class="col-md-6">
                    <label for="license_type" class="form-label small fw-semibold">License Type *</label>
                    <input type="text" id="license_type" name="license_type" class="form-control" required
                           placeholder="e.g., Form 20 (Retail Drug License)"
                           value="{{ old('license_type', $license->license_type) }}">
                </div>
                <div class="col-md-6">
                    <label for="issuing_authority" class="form-label small fw-semibold">Issuing Authority</label>
                    <input type="text" id="issuing_authority" name="issuing_authority" class="form-control"
                           value="{{ old('issuing_authority', $license->issuing_authority) }}">
                </div>
                <div class="col-md-3">
                    <label for="issue_date" class="form-label small fw-semibold">Issue Date</label>
                    <input type="date" id="issue_date" name="issue_date" class="form-control"
                           value="{{ old('issue_date', $license->issue_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label for="valid_until" class="form-label small fw-semibold">Valid Until</label>
                    <input type="date" id="valid_until" name="valid_until" class="form-control"
                           value="{{ old('valid_until', $license->valid_until?->format('Y-m-d')) }}">
                </div>
                <div class="col-12">
                    <label for="store_address" class="form-label small fw-semibold">Licensed Store Address *</label>
                    <textarea id="store_address" name="store_address" rows="2" class="form-control" required>{{ old('store_address', $license->store_address) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="document" class="form-label small fw-semibold">Upload License Document (PDF, JPG, PNG)</label>
                    <input type="file" id="document" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if($license->document_url)
                        <div class="mt-2 small d-flex align-items-center gap-3">
                            <a href="{{ $license->document_url }}" target="_blank" rel="noopener" class="text-success">
                                <i class="fa-solid fa-file me-1"></i> Current Document
                            </a>
                            <label class="form-check-label text-danger">
                                <input type="checkbox" name="remove_document" value="1" class="form-check-input me-1"> Remove
                            </label>
                        </div>
                    @endif
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                               @checked(old('is_active', $license->is_active ?? true))>
                        <label class="form-check-label small fw-semibold" for="is_active">Display on Public Drug License Page</label>
                    </div>
                </div>
                <div class="col-12">
                    <label for="notes" class="form-label small fw-semibold">Notes</label>
                    <textarea id="notes" name="notes" rows="2" class="form-control">{{ old('notes', $license->notes) }}</textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cc-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $license->exists ? 'Update License' : 'Save License' }}
                </button>
                <a href="{{ route('admin.licenses.index') }}" class="btn btn-cc-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
