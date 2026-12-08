@extends('layouts.public')

@section('title', ($storeProfile->store_name ?? 'CityCare Medical Store') . ' — ' . ($storeProfile->tagline ?? 'Your Trusted Partner in Healthcare'))

@section('content')
    {{-- Hero Section --}}
    <section class="cc-hero">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="cc-section-kicker">
                        <i class="fa-solid fa-hospital-user me-1"></i>
                        {{ $storeProfile->store_name ?? 'CityCare Medical Store' }} · Lucknow
                    </span>
                    <h1 class="cc-hero-title mb-3">Your Health, Our Priority.</h1>
                    <p class="cc-hero-subtitle mb-4">
                        Reliable pharmacy information, transparent medicine availability, and trusted healthcare service — all in one place.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('medicines') }}" class="btn btn-cc-primary">
                            <i class="fa-solid fa-pills me-2"></i> Explore Medicines
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-cc-outline">
                            <i class="fa-solid fa-location-dot me-2"></i> Contact Store
                        </a>
                    </div>
                    <div class="row g-3 pt-2 border-top small text-muted">
                        <div class="col-sm-6">
                            <div class="fw-semibold text-dark">
                                <i class="fa-regular fa-clock text-success me-1"></i> Store Hours
                            </div>
                            {{ $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM' }}
                        </div>
                        <div class="col-sm-6">
                            <div class="fw-semibold text-dark">
                                <i class="fa-solid fa-phone text-success me-1"></i> Pharmacy Desk
                            </div>
                            <a href="{{ $storeProfile?->tel_href ?? 'tel:+919876543210' }}" class="text-decoration-none text-muted">
                                {{ $storeProfile->phone ?? '+91 98765 43210' }}
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cc-hero-photo-wrap">
                        <img src="{{ asset('images/pharmacy-hero.jpg') }}"
                             alt="CityCare Medical Store clean pharmacy counter and organized medicine shelves"
                             class="cc-hero-photo">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Demo Sample Notice + Store Information Summary --}}
    <section class="cc-section pb-4">
        <div class="container">
            <x-demo-banner class="mb-4" />

            <div class="row g-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-card p-3 h-100">
                        <div class="small text-muted mb-1">Registered Store</div>
                        <div class="fw-bold font-heading text-dark">{{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</div>
                        <div class="small text-muted mt-1">Proprietor: {{ $storeProfile->owner_name ?? 'Rajesh Kumar' }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-card p-3 h-100">
                        <div class="small text-muted mb-1">Store Address</div>
                        <div class="fw-semibold text-dark small">{{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-card p-3 h-100">
                        <div class="small text-muted mb-1">Working Hours</div>
                        <div class="fw-bold font-heading text-dark">{{ $storeProfile->business_days ?? 'Monday – Sunday' }}</div>
                        <div class="small text-muted mt-1">{{ $storeProfile->opening_time ?? '9:00 AM' }} – {{ $storeProfile->closing_time ?? '10:00 PM' }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="cc-card p-3 h-100">
                        <div class="small text-muted mb-1">Sample Catalog Status</div>
                        <div class="fw-bold font-heading text-dark tabular-nums">{{ $availableMedicines }} / {{ $totalMedicines }} Available</div>
                        <div class="small text-muted mt-1">Across {{ $totalCategories }} therapeutic categories</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Drug License Preview & Registered Pharmacist Preview --}}
    <section class="cc-section cc-section-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="cc-section-kicker">Compliance Overview</span>
                                    <h2 class="h4 fw-bold mb-0">Drug License Information</h2>
                                </div>
                                <span class="badge text-bg-light border text-secondary">Demo Record</span>
                            </div>
                            <p class="small text-muted mb-3">
                                Retail pharmacy license details displayed for visitor transparency. Actual statutory records must be verified with the relevant licensing authority.
                            </p>

                            @forelse($drugLicenses->take(2) as $license)
                                <div class="border rounded p-3 mb-3 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-semibold text-dark small">{{ $license->license_type }}</span>
                                        <span class="badge bg-white text-dark border tabular-nums">{{ $license->license_number }}</span>
                                    </div>
                                    <div class="small text-muted">
                                        Holder: {{ $license->license_holder_name }}
                                        @if($license->valid_until)
                                            · Valid until {{ $license->valid_until->format('d M Y') }}
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="small text-muted">No active demo license records configured.</p>
                            @endforelse
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('drug-license') }}" class="btn btn-cc-outline btn-sm">
                                View Full License Details <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div>
                                    <span class="cc-section-kicker">Qualified Supervision</span>
                                    <h2 class="h4 fw-bold mb-0">Registered Pharmacist</h2>
                                </div>
                                <span class="badge text-bg-light border text-secondary">Demo Profile</span>
                            </div>

                            @if($primaryPharmacist)
                                <div class="d-flex flex-column flex-sm-row gap-3 align-items-start">
                                    <img src="{{ $primaryPharmacist->photo_url }}"
                                         alt="{{ $primaryPharmacist->full_name }}"
                                         class="rounded border object-fit-cover flex-shrink-0"
                                         style="width: 112px; height: 112px;">
                                    <div>
                                        <h3 class="h5 fw-bold mb-1">{{ $primaryPharmacist->full_name }}</h3>
                                        <div class="small text-success fw-semibold mb-2">{{ $primaryPharmacist->qualification }}</div>
                                        <div class="small text-muted mb-1">
                                            <strong>Reg. No:</strong> <span class="tabular-nums">{{ $primaryPharmacist->registration_number }}</span>
                                        </div>
                                        @if($primaryPharmacist->pharmacy_association)
                                            <div class="small text-muted mb-2">{{ $primaryPharmacist->pharmacy_association }}</div>
                                        @endif
                                        <p class="small text-muted mb-0">
                                            {{ \Illuminate\Support\Str::limit($primaryPharmacist->professional_profile, 145) }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <p class="small text-muted">Pharmacist profile information is not available.</p>
                            @endif
                        </div>

                        <div class="pt-3">
                            <a href="{{ route('pharmacist') }}" class="btn btn-cc-outline btn-sm">
                                View Pharmacist Profile <i class="fa-solid fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Medicine Availability Preview --}}
    <section class="cc-section">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
                <div>
                    <span class="cc-section-kicker">Sample Inventory Directory</span>
                    <h2 class="h3 fw-bold mb-1">Medicine Availability Preview</h2>
                    <p class="text-muted small mb-0">
                        Reference list of commonly requested medicines (demo sample data, not connected to live POS stock).
                        @if($latestStockUpdate)
                            Latest update: <strong>{{ \Illuminate\Support\Carbon::parse($latestStockUpdate)->format('d M Y, h:i A') }}</strong>
                        @endif
                    </p>
                </div>
                <a href="{{ route('medicines') }}" class="btn btn-cc-primary btn-sm flex-shrink-0">
                    Browse Full Stock List <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="cc-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table cc-table table-hover">
                        <thead>
                            <tr>
                                <th>Medicine Name</th>
                                <th>Generic Name</th>
                                <th>Category</th>
                                <th>Price (MRP)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($featuredMedicines as $medicine)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $medicine->medicine_name }}</div>
                                        @if($medicine->pack_size)
                                            <div class="small text-muted">{{ $medicine->pack_size }}</div>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $medicine->generic_name }}</td>
                                    <td>{{ $medicine->category->name ?? 'General' }}</td>
                                    <td class="fw-semibold tabular-nums">₹{{ number_format((float) $medicine->price, 2) }}</td>
                                    <td><x-status-badge :status="$medicine->availability_status" /></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No demo medicines listed yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose Us Section --}}
    <section class="cc-section cc-section-light">
        <div class="container">
            <div class="mb-4">
                <span class="cc-section-kicker">Pharmacy Standards</span>
                <h2 class="h3 fw-bold mb-1">Why Families Trust {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</h2>
                <p class="text-muted small mb-0">Practical retail pharmacy practices focused on accuracy, storage hygiene, and clear guidance.</p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="cc-card p-4 h-100">
                        <div class="text-success fs-5 mb-2"><i class="fa-solid fa-user-check"></i></div>
                        <h3 class="h6 fw-bold mb-2">Pharmacist Supervision</h3>
                        <p class="small text-muted mb-0">Prescriptions are reviewed and dispensed under the guidance of a registered pharmacist.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cc-card p-4 h-100">
                        <div class="text-success fs-5 mb-2"><i class="fa-solid fa-temperature-low"></i></div>
                        <h3 class="h6 fw-bold mb-2">Proper Storage Care</h3>
                        <p class="small text-muted mb-0">Organized shelving and controlled storage conditions for temperature-sensitive products.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cc-card p-4 h-100">
                        <div class="text-success fs-5 mb-2"><i class="fa-solid fa-clipboard-list"></i></div>
                        <h3 class="h6 fw-bold mb-2">Transparent Information</h3>
                        <p class="small text-muted mb-0">Clear generic composition, MRP pricing, and availability status before visiting the store.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="cc-card p-4 h-100">
                        <div class="text-success fs-5 mb-2"><i class="fa-solid fa-file-shield"></i></div>
                        <h3 class="h6 fw-bold mb-2">Open Compliance Display</h3>
                        <p class="small text-muted mb-0">Dedicated drug license and pharmacist credential pages accessible anytime via web or QR code.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Store Location Preview & Contact CTA --}}
    <section class="cc-section">
        <div class="container">
            <div class="cc-card p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="cc-section-kicker">Visit or Call the Pharmacy</span>
                        <h2 class="h3 fw-bold mb-2">Store Location &amp; Inquiries</h2>
                        <p class="text-muted mb-3">
                            Need to confirm a specific medicine or speak with our pharmacist before visiting? Call or message our store desk directly during working hours.
                        </p>
                        <div class="row g-3 small mb-3">
                            <div class="col-sm-6">
                                <div class="text-muted">Address</div>
                                <div class="fw-semibold text-dark">{{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted">Business Hours</div>
                                <div class="fw-semibold text-dark">{{ $storeProfile?->formatted_hours ?? 'Monday – Sunday, 9:00 AM – 10:00 PM' }}</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $storeProfile?->tel_href ?? 'tel:+919876543210' }}" class="btn btn-cc-primary">
                                <i class="fa-solid fa-phone me-1"></i> Call {{ $storeProfile->phone ?? '+91 98765 43210' }}
                            </a>
                            <a href="{{ $storeProfile?->whatsapp_href ?? 'https://wa.me/919876543210' }}" target="_blank" rel="noopener" class="btn btn-cc-outline">
                                <i class="fa-brands fa-whatsapp text-success me-1"></i> WhatsApp Desk
                            </a>
                            @if($storeProfile?->google_maps_directions_url)
                                <a href="{{ $storeProfile->google_maps_directions_url }}" target="_blank" rel="noopener" class="btn btn-cc-outline">
                                    <i class="fa-solid fa-diamond-turn-right me-1"></i> Get Directions
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="border rounded overflow-hidden bg-light" style="height: 240px;">
                            <iframe
                                title="Store Location Map"
                                src="{{ $storeProfile->google_maps_embed_url ?? 'https://www.google.com/maps?q=Gomti+Nagar,Lucknow,Uttar+Pradesh,India&output=embed' }}"
                                width="100%"
                                height="240"
                                style="border:0;"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
