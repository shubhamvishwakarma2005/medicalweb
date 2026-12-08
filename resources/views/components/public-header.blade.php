@props(['storeProfile' => null])

@php
    $storeName = $storeProfile->store_name ?? 'CityCare Medical Store';
    $tagline = $storeProfile->tagline ?? 'Your Trusted Partner in Healthcare';
    $phone = $storeProfile->phone ?? '+91 98765 43210';
    $telHref = $storeProfile?->tel_href ?? 'tel:+919876543210';
    $hours = $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM';
    $address = $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India';
@endphp

<div class="cc-utility-bar d-none d-md-block">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span class="cc-demo-pill">
                    <i class="fa-solid fa-circle-info"></i> Demo Sample Data
                </span>
                <span><i class="fa-regular fa-clock me-1"></i> {{ $hours }}</span>
                <span class="d-none d-lg-inline"><i class="fa-solid fa-location-dot me-1"></i> {{ $address }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ $telHref }}"><i class="fa-solid fa-phone me-1"></i> {{ $phone }}</a>
                <a href="{{ route('admin.login') }}" class="text-white-50">
                    <i class="fa-solid fa-lock me-1"></i> Admin Portal
                </a>
            </div>
        </div>
    </div>
</div>

<header class="cc-navbar sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg p-0" aria-label="Primary Navigation">
            <a class="navbar-brand d-flex align-items-center gap-2 me-3" href="{{ route('home') }}">
                @if($storeProfile?->logo_url)
                    <img src="{{ $storeProfile->logo_url }}" alt="{{ $storeName }} Logo" class="cc-brand-logo-img">
                @else
                    <span class="cc-brand-mark" aria-hidden="true">
                        <i class="fa-solid fa-notes-medical"></i>
                    </span>
                @endif
                <div>
                    <div class="cc-brand-name">{{ $storeName }}</div>
                    <div class="cc-brand-tagline d-none d-sm-block">{{ $tagline }}</div>
                </div>
            </a>

            <button class="navbar-toggler border" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbarNav"
                    aria-controls="publicNavbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('medicines') ? 'active' : '' }}" href="{{ route('medicines') }}">Medicines</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('drug-license') ? 'active' : '' }}" href="{{ route('drug-license') }}">Drug License</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pharmacist') ? 'active' : '' }}" href="{{ route('pharmacist') }}">Pharmacist</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ $telHref }}" class="btn btn-cc-primary btn-sm w-100 w-lg-auto">
                            <i class="fa-solid fa-phone me-1"></i> Call Now
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>
