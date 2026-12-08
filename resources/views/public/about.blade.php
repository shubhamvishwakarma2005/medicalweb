@extends('layouts.public')

@section('title', 'About Us — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-page-header">
        <div class="container">
            <span class="cc-section-kicker">Store Overview</span>
            <h1 class="h2 fw-bold mb-2">About {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</h1>
            <p class="text-muted mb-0">{{ $storeProfile->tagline ?? 'Your Trusted Partner in Healthcare' }}</p>
        </div>
    </section>

    <section class="cc-section">
        <div class="container">
            <x-demo-banner class="mb-4" />

            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <div class="cc-card p-4 mb-4">
                        <h2 class="h4 fw-bold mb-3">Store Introduction</h2>
                        <p class="text-muted mb-3">
                            {{ $storeProfile->about_intro ?? 'CityCare Medical Store is a neighborhood retail pharmacy dedicated to delivering genuine medicines, transparent stock information, and attentive pharmacist guidance for families across Gomti Nagar, Lucknow.' }}
                        </p>
                        <p class="text-muted mb-0">
                            Every aspect of this portal—from medicine catalog entries to pharmacist registration details and drug license summaries—is structured to help patients verify store credentials and check sample availability before visiting the counter.
                        </p>
                    </div>

                    <div class="cc-card p-4">
                        <h2 class="h4 fw-bold mb-3">Our Commitment to Customers</h2>
                        <p class="text-muted mb-3">
                            {{ $storeProfile->commitment_text ?? 'We prioritize patient safety by dispensing medicines strictly under registered pharmacist supervision, maintaining temperature-controlled storage for sensitive formulations, and providing clear, honest availability updates.' }}
                        </p>
                        <div class="row g-3 pt-2">
                            <div class="col-sm-6">
                                <div class="border rounded p-3 bg-light h-100">
                                    <div class="fw-bold text-dark small mb-1">
                                        <i class="fa-solid fa-check text-success me-1"></i> Honest Availability Notice
                                    </div>
                                    <div class="small text-muted">This public portal does not process online sales or unverified orders; medicines are dispensed strictly in-store.</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded p-3 bg-light h-100">
                                    <div class="fw-bold text-dark small mb-1">
                                        <i class="fa-solid fa-check text-success me-1"></i> Qualified Guidance
                                    </div>
                                    <div class="small text-muted">Managed under registered pharmacist oversight for accurate dosage and storage advice.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="cc-card p-4 mb-4">
                        <h3 class="h5 fw-bold mb-3">Pharmacy Information</h3>
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Store Name</span>
                            <span class="cc-kv-value">{{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</span>
                        </div>
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Owner / Proprietor</span>
                            <span class="cc-kv-value">{{ $storeProfile->owner_name ?? 'Rajesh Kumar' }}</span>
                        </div>
                        @if($primaryPharmacist)
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">Registered Pharmacist</span>
                                <span class="cc-kv-value">{{ $primaryPharmacist->full_name }}</span>
                            </div>
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">Pharmacist Reg. No.</span>
                                <span class="cc-kv-value tabular-nums">{{ $primaryPharmacist->registration_number }}</span>
                            </div>
                        @endif
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Working Hours</span>
                            <span class="cc-kv-value">{{ $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM' }}</span>
                        </div>
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Store Address</span>
                            <span class="cc-kv-value">{{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}</span>
                        </div>
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Phone</span>
                            <span class="cc-kv-value">
                                <a href="{{ $storeProfile?->tel_href ?? 'tel:+919876543210' }}" class="text-decoration-none text-success">
                                    {{ $storeProfile->phone ?? '+91 98765 43210' }}
                                </a>
                            </span>
                        </div>
                        <div class="cc-kv-row">
                            <span class="cc-kv-label">Email</span>
                            <span class="cc-kv-value">
                                <a href="mailto:{{ $storeProfile->email ?? 'info@citycare-demo.in' }}" class="text-decoration-none">
                                    {{ $storeProfile->email ?? 'info@citycare-demo.in' }}
                                </a>
                            </span>
                        </div>
                    </div>

                    <div class="cc-card p-4 bg-light">
                        <div class="d-flex justify-content-between text-center">
                            <div>
                                <div class="h4 fw-bold text-dark mb-0 tabular-nums">{{ $medicineCount }}</div>
                                <div class="small text-muted">Sample Medicines</div>
                            </div>
                            <div class="border-start px-3">
                                <div class="h4 fw-bold text-dark mb-0 tabular-nums">{{ $categoryCount }}</div>
                                <div class="small text-muted">Categories</div>
                            </div>
                            <div class="border-start ps-3">
                                <div class="h4 fw-bold text-dark mb-0 tabular-nums">{{ $licensesCount }}</div>
                                <div class="small text-muted">Demo Licenses</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
