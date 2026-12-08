@extends('layouts.admin')

@section('title', $pharmacist->exists ? 'Edit Pharmacist Profile' : 'Add Pharmacist Profile')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">{{ $pharmacist->exists ? 'Edit Pharmacist Profile' : 'Add Pharmacist Profile' }}</h1>
            <p class="small text-muted mb-0">Maintain accurate pharmacist registration details and profile photo.</p>
        </div>
        <a href="{{ route('admin.pharmacists.index') }}" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Pharmacists
        </a>
    </div>

    <div class="cc-card p-4">
        <form method="POST"
              action="{{ $pharmacist->exists ? route('admin.pharmacists.update', $pharmacist) : route('admin.pharmacists.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($pharmacist->exists)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="full_name" class="form-label small fw-semibold">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required
                           value="{{ old('full_name', $pharmacist->full_name) }}">
                </div>
                <div class="col-md-6">
                    <label for="registration_number" class="form-label small fw-semibold">Registration Number *</label>
                    <input type="text" id="registration_number" name="registration_number" class="form-control" required
                           value="{{ old('registration_number', $pharmacist->registration_number) }}">
                </div>
                <div class="col-md-6">
                    <label for="qualification" class="form-label small fw-semibold">Qualification *</label>
                    <input type="text" id="qualification" name="qualification" class="form-control" required
                           placeholder="e.g., B.Pharm, Registered Pharmacist"
                           value="{{ old('qualification', $pharmacist->qualification) }}">
                </div>
                <div class="col-md-4">
                    <label for="designation" class="form-label small fw-semibold">Designation</label>
                    <input type="text" id="designation" name="designation" class="form-control"
                           value="{{ old('designation', $pharmacist->designation) }}">
                </div>
                <div class="col-md-2">
                    <label for="experience_years" class="form-label small fw-semibold">Experience (Yrs)</label>
                    <input type="number" id="experience_years" name="experience_years" min="0" max="70" class="form-control"
                           value="{{ old('experience_years', $pharmacist->experience_years) }}">
                </div>
                <div class="col-12">
                    <label for="pharmacy_association" class="form-label small fw-semibold">Pharmacy Association Details</label>
                    <input type="text" id="pharmacy_association" name="pharmacy_association" class="form-control"
                           value="{{ old('pharmacy_association', $pharmacist->pharmacy_association) }}">
                </div>
                <div class="col-12">
                    <label for="professional_profile" class="form-label small fw-semibold">Professional Profile</label>
                    <textarea id="professional_profile" name="professional_profile" rows="4" class="form-control">{{ old('professional_profile', $pharmacist->professional_profile) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label for="photo" class="form-label small fw-semibold">Profile Photograph (JPG, PNG, WEBP)</label>
                    <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                    @if($pharmacist->photo_path)
                        <div class="mt-2 d-flex align-items-center gap-3">
                            <img src="{{ $pharmacist->photo_url }}" alt="Preview" class="rounded border object-fit-cover" style="width: 56px; height: 56px;">
                            <label class="form-check-label small text-danger">
                                <input type="checkbox" name="remove_photo" value="1" class="form-check-input me-1"> Reset to default photo
                            </label>
                        </div>
                    @endif
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-end gap-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_primary" name="is_primary" value="1"
                               @checked(old('is_primary', $pharmacist->is_primary))>
                        <label class="form-check-label small fw-semibold" for="is_primary">Set as Primary Pharmacist-in-Charge</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                               @checked(old('is_active', $pharmacist->is_active ?? true))>
                        <label class="form-check-label small fw-semibold" for="is_active">Visible on Public Website</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-cc-primary">
                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $pharmacist->exists ? 'Update Profile' : 'Save Pharmacist' }}
                </button>
                <a href="{{ route('admin.pharmacists.index') }}" class="btn btn-cc-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
