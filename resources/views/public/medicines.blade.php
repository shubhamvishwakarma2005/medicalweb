@extends('layouts.public')

@section('title', 'Medicine Stock & Availability — ' . ($storeProfile->store_name ?? 'CityCare Medical Store'))

@section('content')
    <section class="cc-page-header">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
                <div>
                    <span class="cc-section-kicker">Sample Inventory Reference</span>
                    <h1 class="h2 fw-bold mb-1">Medicine Availability Directory</h1>
                    <p class="text-muted mb-0">
                        Search by medicine name, generic salt, or manufacturer, and filter by therapeutic category or status.
                    </p>
                </div>
                <div class="text-md-end small">
                    <div class="text-muted">Latest Stock Update</div>
                    <div class="fw-bold text-dark">
                        @if($latestStockUpdate)
                            {{ \Illuminate\Support\Carbon::parse($latestStockUpdate)->format('d M Y, h:i A') }}
                        @else
                            Not recorded
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cc-section">
        <div class="container">
            {{-- Important Demo / Non-Live Stock Disclaimer --}}
            <div class="cc-demo-notice d-flex align-items-start gap-2 mb-4" role="note">
                <i class="fa-solid fa-circle-info mt-1 flex-shrink-0"></i>
                <div>
                    <strong>Demo / Sample Stock Data Notice:</strong>
                    The medicines, prices, and availability statuses displayed below are <strong>demo/sample data</strong> for presentation purposes and do not represent live pharmacy inventory. Online purchasing, payments, and prescription uploads are not enabled. Please call the store desk to confirm real-time availability.
                </div>
            </div>

            {{-- Summary Metrics Strip --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                        <span class="small text-muted fw-medium">Total Listed Items</span>
                        <span class="fw-bold fs-5 text-dark tabular-nums">{{ $totalMedicines }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                        <span class="small text-muted fw-medium">Marked Available</span>
                        <span class="fw-bold fs-5 text-success tabular-nums">{{ $availableMedicines }}</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                        <span class="small text-muted fw-medium">Marked Out of Stock</span>
                        <span class="fw-bold fs-5 text-danger tabular-nums">{{ $outOfStockMedicines }}</span>
                    </div>
                </div>
            </div>

            {{-- Search & Filter Bar --}}
            <div class="cc-card p-3 mb-4">
                <form method="GET" action="{{ route('medicines') }}" class="row g-2 align-items-end">
                    <div class="col-lg-5">
                        <label for="search" class="form-label small fw-semibold mb-1">Search Medicine</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="search" name="search" value="{{ $search }}" class="form-control"
                                   placeholder="Search medicine name, generic salt, or manufacturer...">
                        </div>
                    </div>
                    <div class="col-md-5 col-lg-3">
                        <label for="category" class="form-label small fw-semibold mb-1">Category</label>
                        <select id="category" name="category" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $category->id === (string) $categoryId)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 col-lg-2">
                        <label for="availability" class="form-label small fw-semibold mb-1">Availability</label>
                        <select id="availability" name="availability" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="available" @selected($availability === 'available')>Available</option>
                            <option value="out_of_stock" @selected($availability === 'out_of_stock')>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-lg-2 d-flex gap-2">
                        <button type="submit" class="btn btn-cc-primary w-100">Filter</button>
                        @if($search !== '' || $categoryId !== '' || $availability !== '')
                            <a href="{{ route('medicines') }}" class="btn btn-cc-outline" title="Reset Filters">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Medicine Table --}}
            <div class="cc-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table cc-table table-hover">
                        <thead>
                            <tr>
                                <th>Medicine Name</th>
                                <th>Generic Name</th>
                                <th>Category</th>
                                <th>Manufacturer</th>
                                <th>Price (MRP)</th>
                                @if($storeProfile?->is_hospital_pharmacy)
                                    <th>PTR</th>
                                    <th>PTC</th>
                                @endif
                                <th>Availability</th>
                                <th>Last Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($medicines as $medicine)
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $medicine->medicine_name }}</div>
                                        @if($medicine->pack_size)
                                            <div class="small text-muted">{{ $medicine->pack_size }}</div>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ $medicine->generic_name }}</td>
                                    <td>
                                        <span class="badge text-bg-light border text-secondary fw-medium">
                                            {{ $medicine->category->name ?? 'General' }}
                                        </span>
                                    </td>
                                    <td class="small">{{ $medicine->manufacturer }}</td>
                                    <td class="fw-semibold tabular-nums">₹{{ number_format((float) $medicine->price, 2) }}</td>
                                    @if($storeProfile?->is_hospital_pharmacy)
                                        <td class="small tabular-nums">
                                            {{ $medicine->ptr !== null ? '₹' . number_format((float) $medicine->ptr, 2) : '—' }}
                                        </td>
                                        <td class="small tabular-nums">
                                            {{ $medicine->ptc !== null ? '₹' . number_format((float) $medicine->ptc, 2) : '—' }}
                                        </td>
                                    @endif
                                    <td><x-status-badge :status="$medicine->availability_status" /></td>
                                    <td class="small text-muted tabular-nums">
                                        {{ $medicine->last_updated_at ? $medicine->last_updated_at->format('d M Y') : $medicine->updated_at->format('d M Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $storeProfile?->is_hospital_pharmacy ? 9 : 7 }}" class="text-center py-5 text-muted">
                                        No medicines matched your current search or filter criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($medicines->hasPages())
                    <div class="p-3 border-top bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                        <div class="small text-muted">
                            Showing {{ $medicines->firstItem() }} to {{ $medicines->lastItem() }} of {{ $medicines->total() }} medicines
                        </div>
                        <div>
                            {{ $medicines->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
