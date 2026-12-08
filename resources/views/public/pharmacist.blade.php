@extends('layouts.public')

@section('title', 'Registered Pharmacist Profile — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-page-header">
        <div class="container">
            <span class="cc-section-kicker">Qualified Pharmacy Supervision</span>
            <h1 class="h2 fw-bold mb-2">Registered Pharmacist Profile</h1>
            <p class="text-muted mb-0">
                Credentials and professional overview of the pharmacy's registered pharmacist personnel.
            </p>
        </div>
    </section>

    <section class="cc-section bg-white">
        <div class="container">
            <x-demo-banner class="mb-4" />

            @forelse($pharmacists as $pharmacist)
                <div class="cc-card p-4 p-lg-5 mb-4 bg-white">
                    <div class="row g-4 align-items-start">
                        <div class="col-md-4 col-lg-3 text-center text-md-start">
                            <img src="{{ $pharmacist->photo_url }}"
                                 alt="{{ $pharmacist->full_name }}"
                                 class="cc-pharmacist-photo mb-3">
                            @if($pharmacist->is_primary)
                                <div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        Primary Pharmacist-in-Charge
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-8 col-lg-9">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 border-bottom pb-3 mb-3">
                                <div>
                                    <h2 class="h3 fw-bold mb-1">{{ $pharmacist->full_name }}</h2>
                                    <div class="text-success fw-semibold">{{ $pharmacist->qualification }}</div>
                                    @if($pharmacist->designation)
                                        <div class="small text-muted mt-1">{{ $pharmacist->designation }}</div>
                                    @endif
                                </div>
                                <div class="text-md-end">
                                    <div class="small text-muted">Registration Number</div>
                                    <div class="fw-bold text-dark tabular-nums">{{ $pharmacist->registration_number }}</div>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded border h-100">
                                        <div class="small text-muted mb-1">Pharmacy Association Details</div>
                                        <div class="fw-semibold text-dark small">
                                            {{ $pharmacist->pharmacy_association ?: 'State Pharmacy Council (Demo Entry)' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded border h-100">
                                        <div class="small text-muted mb-1">Associated Pharmacy</div>
                                        <div class="fw-semibold text-dark small">
                                            {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}
                                            @if($pharmacist->experience_years)
                                                · {{ $pharmacist->experience_years }} Years Experience
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h3 class="h6 fw-bold text-uppercase text-muted mb-2">Professional Profile</h3>
                            <p class="text-muted mb-0">
                                {{ $pharmacist->professional_profile ?: 'Responsible for prescription review, patient medication counseling, and proper storage compliance.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="cc-card p-5 text-center text-muted">
                    No pharmacist profiles are currently available.
                </div>
            @endforelse
        </div>
    </section>
@endsection
