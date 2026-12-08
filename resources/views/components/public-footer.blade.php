@props(['storeProfile' => null])

@php
    $storeName = $storeProfile->store_name ?? 'CityCare Medical Store';
    $tagline = $storeProfile->tagline ?? 'Your Trusted Partner in Healthcare';
    $phone = $storeProfile->phone ?? '+91 98765 43210';
    $email = $storeProfile->email ?? 'info@citycare-demo.in';
    $address = $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India';
    $hours = $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM';
    $telHref = $storeProfile?->tel_href ?? 'tel:+919876543210';
    $waHref = $storeProfile?->whatsapp_href ?? 'https://wa.me/919876543210';
@endphp

<footer class="cc-footer pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="cc-brand-mark">
                        <i class="fa-solid fa-notes-medical"></i>
                    </span>
                    <div>
                        <div class="text-white fw-bold font-heading">{{ $storeName }}</div>
                        <div class="small text-white-50">{{ $tagline }}</div>
                    </div>
                </div>
                <p class="small mb-3">
                    A demonstration retail pharmacy website and digital compliance showcase presenting store profile,
                    sample drug license records, registered pharmacist credentials, and medicine availability data.
                </p>
                <span class="cc-demo-pill">
                    <i class="fa-solid fa-flask"></i> Demo Sample Data Only
                </span>
            </div>

            <div class="col-sm-6 col-lg-2">
                <h6>Quick Links</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('medicines') }}">Medicine Stock</a></li>
                    <li><a href="{{ route('drug-license') }}">Drug License</a></li>
                    <li><a href="{{ route('pharmacist') }}">Pharmacist Profile</a></li>
                    <li><a href="{{ route('contact') }}">Contact Store</a></li>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h6>Store Information</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><i class="fa-solid fa-user-tie me-2 text-success"></i> Proprietor: {{ $storeProfile->owner_name ?? 'Rajesh Kumar' }}</li>
                    <li><i class="fa-solid fa-location-dot me-2 text-success"></i> {{ $address }}</li>
                    <li><i class="fa-regular fa-clock me-2 text-success"></i> {{ $hours }}</li>
                    <li><i class="fa-solid fa-shield-halved me-2 text-success"></i> <a href="{{ route('admin.login') }}">Store Admin Login</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6>Direct Contact</h6>
                <ul class="list-unstyled d-grid gap-2 small mb-3">
                    <li>
                        <a href="{{ $telHref }}"><i class="fa-solid fa-phone me-2 text-success"></i> {{ $phone }}</a>
                    </li>
                    <li>
                        <a href="{{ $waHref }}" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp me-2 text-success"></i> WhatsApp Store Desk</a>
                    </li>
                    <li>
                        <a href="mailto:{{ $email }}"><i class="fa-regular fa-envelope me-2 text-success"></i> {{ $email }}</a>
                    </li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-sm">
                    <i class="fa-solid fa-map-location-dot me-1"></i> Store Directions
                </a>
            </div>
        </div>

        <div class="cc-footer-bottom pt-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2">
            <div>
                &copy; {{ date('Y') }} {{ $storeName }}. Demonstration system — all store details, licenses, medicines, and contacts are fictional DEMO SAMPLE DATA.
            </div>
            <div>
                No online sales, payments, or prescription uploads are processed on this site.
            </div>
        </div>
    </div>
</footer>
