@extends('layouts.public')

@section('title', 'Page Not Found — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-section">
        <div class="container">
            <div class="cc-card p-5 text-center mx-auto" style="max-width: 560px;">
                <div class="text-success fs-1 mb-2"><i class="fa-solid fa-notes-medical"></i></div>
                <div class="small text-uppercase fw-bold text-muted mb-1">Error 404</div>
                <h1 class="h3 fw-bold mb-2">Page Not Found</h1>
                <p class="text-muted small mb-4">
                    The page or record you requested could not be found on {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-cc-primary btn-sm">Go to Homepage</a>
                    <a href="{{ route('medicines') }}" class="btn btn-cc-outline btn-sm">Browse Medicines</a>
                </div>
            </div>
        </div>
    </section>
@endsection
