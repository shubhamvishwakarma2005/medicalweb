@extends('layouts.admin')

@section('title', 'Store Profile Management')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Store Profile Management</h1>
            <p class="small text-muted mb-0">Changes saved here update the public website header, footer, About Us, and Contact pages immediately.</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Site
        </a>
    </div>

    <form method="POST" action="{{ route('admin.store-profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cc-card p-4 mb-4">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Business Identity &amp; Contacts</h2>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="store_name" class="form-label small fw-semibold">Store Name *</label>
                            <input type="text" id="store_name" name="store_name" class="form-control" required
                                   value="{{ old('store_name', $profile->store_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="tagline" class="form-label small fw-semibold">Tagline</label>
                            <input type="text" id="tagline" name="tagline" class="form-control"
                                   value="{{ old('tagline', $profile->tagline) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="owner_name" class="form-label small fw-semibold">Owner / Proprietor Name *</label>
                            <input type="text" id="owner_name" name="owner_name" class="form-control" required
                                   value="{{ old('owner_name', $profile->owner_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" required
                                   value="{{ old('email', $profile->email) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Phone Number *</label>
                            <input type="text" id="phone" name="phone" class="form-control" required
                                   value="{{ old('phone', $profile->phone) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="whatsapp_number" class="form-label small fw-semibold">WhatsApp Number (digits with country code)</label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control"
                                   value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" placeholder="919876543210">
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label small fw-semibold">Store Address *</label>
                            <textarea id="address" name="address" rows="2" class="form-control" required>{{ old('address', $profile->address) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="cc-card p-4 mb-4">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Working Hours &amp; Location</h2>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="business_days" class="form-label small fw-semibold">Business Days *</label>
                            <input type="text" id="business_days" name="business_days" class="form-control" required
                                   value="{{ old('business_days', $profile->business_days) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="opening_time" class="form-label small fw-semibold">Opening Time *</label>
                            <input type="text" id="opening_time" name="opening_time" class="form-control" required
                                   value="{{ old('opening_time', $profile->opening_time) }}">
                        </div>
                        <div class="col-md-4">
                            <label for="closing_time" class="form-label small fw-semibold">Closing Time *</label>
                            <input type="text" id="closing_time" name="closing_time" class="form-control" required
                                   value="{{ old('closing_time', $profile->closing_time) }}">
                        </div>
                        <div class="col-12">
                            <label for="google_maps_directions_url" class="form-label small fw-semibold">Google Maps Directions Link</label>
                            <input type="url" id="google_maps_directions_url" name="google_maps_directions_url" class="form-control"
                                   value="{{ old('google_maps_directions_url', $profile->google_maps_directions_url) }}">
                        </div>
                        <div class="col-12">
                            <label for="google_maps_embed_url" class="form-label small fw-semibold">Google Maps Embed URL</label>
                            <input type="text" id="google_maps_embed_url" name="google_maps_embed_url" class="form-control"
                                   value="{{ old('google_maps_embed_url', $profile->google_maps_embed_url) }}">
                        </div>
                    </div>
                </div>

                <div class="cc-card p-4">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3">About Us Narrative</h2>
                    <div class="mb-3">
                        <label for="about_intro" class="form-label small fw-semibold">Store Introduction</label>
                        <textarea id="about_intro" name="about_intro" rows="3" class="form-control">{{ old('about_intro', $profile->about_intro) }}</textarea>
                    </div>
                    <div>
                        <label for="commitment_text" class="form-label small fw-semibold">Our Commitment to Customers</label>
                        <textarea id="commitment_text" name="commitment_text" rows="3" class="form-control">{{ old('commitment_text', $profile->commitment_text) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="cc-card p-4 mb-4">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Store Logo</h2>
                    @if($profile->logo_url)
                        <div class="mb-3 text-center p-3 bg-light border rounded">
                            <img src="{{ $profile->logo_url }}" alt="Current Store Logo" style="max-height: 80px;">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remove_logo" value="1" id="remove_logo">
                            <label class="form-check-label small text-danger" for="remove_logo">Remove custom logo (use default emblem)</label>
                        </div>
                    @else
                        <div class="mb-3 p-3 bg-light border rounded text-center small text-muted">
                            Using default medical cross emblem.
                        </div>
                    @endif

                    <label for="logo" class="form-label small fw-semibold">Upload New Logo (PNG, JPG, WEBP)</label>
                    <input type="file" id="logo" name="logo" class="form-control form-control-sm" accept="image/*">
                    <div class="form-text small">Recommended square or horizontal logo, max 2 MB.</div>
                </div>

                <div class="cc-card p-4 mb-4">
                    <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Pharmacy Configuration</h2>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_hospital_pharmacy"
                               name="is_hospital_pharmacy" value="1"
                               @checked(old('is_hospital_pharmacy', $profile->is_hospital_pharmacy))>
                        <label class="form-check-label small fw-semibold" for="is_hospital_pharmacy">
                            Hospital Pharmacy Mode (Show PTR &amp; PTC)
                        </label>
                    </div>
                    <p class="small text-muted mt-2 mb-0">
                        Leave off for ordinary retail pharmacies. Enable only if PTR (Price to Retailer) and PTC columns should be displayed in the medicine catalog.
                    </p>
                </div>

                <button type="submit" class="btn btn-cc-primary w-100">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Store Profile
                </button>
            </div>
        </div>
    </form>
@endsection
