@extends('layouts.public')

@section('title', 'Drug License & Store Information — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-page-header">
        <div class="container">
            <span class="cc-section-kicker">Statutory Information Display</span>
            <h1 class="h2 fw-bold mb-2">Drug License &amp; Store Information</h1>
            <p class="text-muted mb-0">
                Structured retail pharmacy license details maintained for transparency and presentation.
            </p>
        </div>
    </section>

    <section class="cc-section">
        <div class="container">
            <div class="cc-demo-notice d-flex align-items-start gap-2 mb-4" role="note">
                <i class="fa-solid fa-triangle-exclamation mt-1 flex-shrink-0"></i>
                <div>
                    <strong>Important Verification Note:</strong>
                    Demo information for presentation purposes. Actual license details must be verified with the relevant authority.
                </div>
            </div>

            <div class="row g-4">
                @forelse($drugLicenses as $license)
                    <div class="col-lg-6">
                        <div class="cc-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
                                <div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">
                                        {{ $license->license_type }}
                                    </span>
                                    <h2 class="h5 fw-bold mb-0 tabular-nums">{{ $license->license_number }}</h2>
                                </div>
                                <span class="badge text-bg-light border text-secondary">Demo Sample</span>
                            </div>

                            <div class="cc-kv-row">
                                <span class="cc-kv-label">Pharmacy Name</span>
                                <span class="cc-kv-value">{{ $license->pharmacy_name }}</span>
                            </div>
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">License Holder Name</span>
                                <span class="cc-kv-value">{{ $license->license_holder_name }}</span>
                            </div>
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">Drug License Number</span>
                                <span class="cc-kv-value tabular-nums">{{ $license->license_number }}</span>
                            </div>
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">License Type</span>
                                <span class="cc-kv-value">{{ $license->license_type }}</span>
                            </div>
                            <div class="cc-kv-row">
                                <span class="cc-kv-label">Store Address</span>
                                <span class="cc-kv-value">{{ $license->store_address }}</span>
                            </div>
                            @if($license->issuing_authority)
                                <div class="cc-kv-row">
                                    <span class="cc-kv-label">Issuing Authority</span>
                                    <span class="cc-kv-value">{{ $license->issuing_authority }}</span>
                                </div>
                            @endif
                            @if($license->issue_date || $license->valid_until)
                                <div class="cc-kv-row">
                                    <span class="cc-kv-label">License Validity</span>
                                    <span class="cc-kv-value tabular-nums">
                                        {{ $license->issue_date ? $license->issue_date->format('d M Y') : 'N/A' }}
                                        &ndash;
                                        {{ $license->valid_until ? $license->valid_until->format('d M Y') : 'Not Specified' }}
                                    </span>
                                </div>
                            @endif

                            @if($license->notes)
                                <div class="mt-3 p-3 bg-light rounded border small text-muted">
                                    {{ $license->notes }}
                                </div>
                            @endif

                            @if($license->document_url)
                                <div class="mt-3 pt-2">
                                    <a href="{{ $license->document_url }}" target="_blank" rel="noopener" class="btn btn-cc-outline btn-sm">
                                        <i class="fa-solid fa-file-arrow-down me-1"></i> View Uploaded License Document
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="cc-card p-5 text-center text-muted">
                            No active drug license records are currently listed.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="cc-card p-4 mt-4 bg-light">
                <p class="small text-muted mb-0">
                    <i class="fa-solid fa-circle-info me-1 text-secondary"></i>
                    Disclaimer: Displaying sample records on this demonstration site does not constitute regulatory certification or official compliance verification.
                </p>
            </div>
        </div>
    </section>
@endsection
