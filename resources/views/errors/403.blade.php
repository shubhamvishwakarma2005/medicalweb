@extends('layouts.public')

@section('title', 'Access Restricted — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-section">
        <div class="container">
            <div class="cc-card p-5 text-center mx-auto" style="max-width: 560px;">
                <div class="text-danger fs-1 mb-2"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="small text-uppercase fw-bold text-muted mb-1">Error 403</div>
                <h1 class="h3 fw-bold mb-2">Access Restricted</h1>
                <p class="text-muted small mb-4">
                    Administrator privileges are required to access this section.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-cc-primary btn-sm">Return Home</a>
                    <a href="{{ route('admin.login') }}" class="btn btn-cc-outline btn-sm">Admin Sign In</a>
                </div>
            </div>
        </div>
    </section>
@endsection
