@extends('layouts.public')

@section('title', 'Contact Store — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-page-header">
        <div class="container">
            <span class="cc-section-kicker">Store Desk &amp; Directions</span>
            <h1 class="h2 fw-bold mb-2">Contact {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</h1>
            <p class="text-muted mb-0">
                Reach our pharmacy counter directly by phone, WhatsApp, or email, or view directions to the store.
            </p>
        </div>
    </section>

    <section class="cc-section">
        <div class="container">
            <x-demo-banner class="mb-4" />
            <x-alert />

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="cc-card p-4 h-100">
                        <h2 class="h4 fw-bold mb-3">Contact Information</h2>
                        <p class="small text-muted mb-4">
                            For medicine availability verification or pharmacist consultation during store hours, please use the direct channels below.
                        </p>

                        <div class="d-grid gap-3">
                            <div class="p-3 border rounded bg-light">
                                <div class="small text-muted mb-1"><i class="fa-solid fa-phone text-success me-1"></i> Phone Number</div>
                                <a href="{{ $storeProfile?->tel_href ?? 'tel:+919876543210' }}" class="fw-bold text-dark text-decoration-none fs-6">
                                    {{ $storeProfile->phone ?? '+91 98765 43210' }}
                                </a>
                            </div>

                            <div class="p-3 border rounded bg-light">
                                <div class="small text-muted mb-1"><i class="fa-brands fa-whatsapp text-success me-1"></i> WhatsApp Contact</div>
                                <a href="{{ $storeProfile?->whatsapp_href ?? 'https://wa.me/919876543210' }}" target="_blank" rel="noopener"
                                   class="fw-bold text-success text-decoration-none">
                                    Message on WhatsApp ({{ $storeProfile->phone ?? '+91 98765 43210' }})
                                    <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                                </a>
                            </div>

                            <div class="p-3 border rounded bg-light">
                                <div class="small text-muted mb-1"><i class="fa-regular fa-envelope text-success me-1"></i> Email Address</div>
                                <a href="mailto:{{ $storeProfile->email ?? 'info@citycare-demo.in' }}" class="fw-bold text-dark text-decoration-none">
                                    {{ $storeProfile->email ?? 'info@citycare-demo.in' }}
                                </a>
                            </div>

                            <div class="p-3 border rounded bg-light">
                                <div class="small text-muted mb-1"><i class="fa-solid fa-location-dot text-success me-1"></i> Full Store Address</div>
                                <div class="fw-semibold text-dark small">
                                    {{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}
                                </div>
                            </div>

                            <div class="p-3 border rounded bg-light">
                                <div class="small text-muted mb-1"><i class="fa-regular fa-clock text-success me-1"></i> Opening Hours</div>
                                <div class="fw-semibold text-dark small">
                                    {{ $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="h4 fw-bold mb-1">Store Location Map</h2>
                                    <p class="small text-muted mb-0">
                                        {{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}
                                    </p>
                                </div>
                                @if($storeProfile?->google_maps_directions_url)
                                    <a href="{{ $storeProfile->google_maps_directions_url }}" target="_blank" rel="noopener" class="btn btn-cc-primary btn-sm">
                                        <i class="fa-solid fa-diamond-turn-right me-1"></i> Open in Google Maps
                                    </a>
                                @endif
                            </div>

                            <div class="border rounded overflow-hidden bg-light mb-3" style="height: 360px;">
                                <iframe
                                    title="CityCare Medical Store Google Maps Location"
                                    src="{{ $storeProfile->google_maps_embed_url ?? 'https://www.google.com/maps?q=Gomti+Nagar,Lucknow,Uttar+Pradesh,India&output=embed' }}"
                                    width="100%"
                                    height="360"
                                    style="border:0;"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                        <div class="p-3 bg-light border rounded d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                            <div class="small text-muted">
                                <strong>Pharmacist Desk:</strong>
                                {{ $primaryPharmacist->full_name ?? 'Amit Sharma' }} ({{ $primaryPharmacist->registration_number ?? 'DEMO-UP-2026-001' }})
                            </div>
                            <a href="{{ $storeProfile?->tel_href ?? 'tel:+919876543210' }}" class="btn btn-cc-outline btn-sm flex-shrink-0">
                                <i class="fa-solid fa-phone me-1"></i> Call Store Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- General Store Inquiry Form --}}
            <div class="cc-card p-4 p-lg-5 mt-4">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <span class="cc-section-kicker">Store Desk Message</span>
                        <h2 class="h4 fw-bold mb-2">Send a General Inquiry</h2>
                        <p class="small text-muted mb-3">
                            Use this form to ask about store timings, directions, or general medicine availability.
                        </p>
                        <div class="p-3 bg-light border rounded small text-muted">
                            <i class="fa-solid fa-shield-halved text-success me-1"></i>
                            <strong>Privacy Note:</strong> Demo inquiry form only. Do not submit prescriptions, personal medical history, or payment details.
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <form method="POST" action="{{ route('contact.submit') }}" class="row g-3">
                            @csrf
                            <div class="col-md-6">
                                <label for="inq_name" class="form-label small fw-semibold">Full Name *</label>
                                <input type="text" id="inq_name" name="name" value="{{ old('name') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="inq_phone" class="form-label small fw-semibold">Phone Number *</label>
                                <input type="text" id="inq_phone" name="phone" value="{{ old('phone') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label for="inq_email" class="form-label small fw-semibold">Email (Optional)</label>
                                <input type="email" id="inq_email" name="email" value="{{ old('email') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label for="inq_subject" class="form-label small fw-semibold">Inquiry Topic *</label>
                                <select id="inq_subject" name="subject" class="form-select" required>
                                    <option value="Medicine Availability Inquiry" @selected(old('subject') === 'Medicine Availability Inquiry')>Medicine Availability Inquiry</option>
                                    <option value="Store Timing & Location" @selected(old('subject') === 'Store Timing & Location')>Store Timing &amp; Location</option>
                                    <option value="Pharmacist Desk Question" @selected(old('subject') === 'Pharmacist Desk Question')>Pharmacist Desk Question</option>
                                    <option value="General Store Feedback" @selected(old('subject') === 'General Store Feedback')>General Store Feedback</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="inq_message" class="form-label small fw-semibold">Message *</label>
                                <textarea id="inq_message" name="message" rows="3" class="form-control" required
                                          placeholder="Write your store inquiry here...">{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-cc-primary">
                                    <i class="fa-regular fa-paper-plane me-1"></i> Submit Inquiry
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
