@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Dashboard Overview</h1>
            <p class="small text-muted mb-0">
                Inventory summary, recent stock updates, and store compliance status.
                <span class="ms-md-2">
                    <strong>Last Website Update:</strong>
                    {{ $lastWebsiteUpdate ? \Illuminate\Support\Carbon::parse($lastWebsiteUpdate)->format('d M Y, h:i A') : 'Not recorded' }}
                </span>
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.medicines.create') }}" class="btn btn-cc-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Add Medicine
            </a>
            <a href="{{ route('admin.stock-updates.index') }}" class="btn btn-cc-outline btn-sm">
                <i class="fa-solid fa-arrows-rotate me-1"></i> Update Stock
            </a>
            <a href="{{ route('admin.qr-code.index') }}" class="btn btn-cc-outline btn-sm">
                <i class="fa-solid fa-qrcode me-1"></i> Generate QR
            </a>
            <a href="{{ route('admin.store-profile.edit') }}" class="btn btn-cc-outline btn-sm">
                <i class="fa-solid fa-store me-1"></i> Store Profile
            </a>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted mb-1">Total Medicines</div>
                    <div class="h3 fw-bold mb-0 tabular-nums">{{ $totalMedicines }}</div>
                </div>
                <span class="cc-stat-icon bg-light text-dark border">
                    <i class="fa-solid fa-pills"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted mb-1">Available Medicines</div>
                    <div class="h3 fw-bold text-success mb-0 tabular-nums">{{ $availableMedicines }}</div>
                </div>
                <span class="cc-stat-icon bg-success-subtle text-success border border-success-subtle">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted mb-1">Out of Stock</div>
                    <div class="h3 fw-bold text-danger mb-0 tabular-nums">{{ $outOfStockMedicines }}</div>
                </div>
                <span class="cc-stat-icon bg-danger-subtle text-danger border border-danger-subtle">
                    <i class="fa-solid fa-circle-xmark"></i>
                </span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted mb-1">Total Categories</div>
                    <div class="h3 fw-bold mb-0 tabular-nums">{{ $totalCategories }}</div>
                </div>
                <span class="cc-stat-icon bg-light text-secondary border">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>
        </div>
    </div>

    {{-- Compliance & Inquiry Action Bar --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                <div class="small">
                    <span class="fw-bold text-dark"><i class="fa-solid fa-clipboard-check text-success me-1"></i> Compliance Checklist:</span>
                    <span class="text-muted">{{ $complianceAttentionCount }} item(s) pending or needing attention</span>
                </div>
                <a href="{{ route('admin.compliance.index') }}" class="btn btn-sm btn-cc-outline">Open Checklist</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="cc-card p-3 d-flex justify-content-between align-items-center">
                <div class="small">
                    <span class="fw-bold text-dark"><i class="fa-solid fa-inbox text-success me-1"></i> Customer Inquiries:</span>
                    <span class="text-muted">{{ $newInquiriesCount }} new inquiry message(s)</span>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-cc-outline">View Inbox</a>
            </div>
        </div>
    </div>

    {{-- Chart.js Inventory Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="cc-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold mb-0">Inventory by Therapeutic Category</h2>
                        <div class="small text-muted">Available vs. Out of Stock items per category</div>
                    </div>
                </div>
                <div style="height: 270px;">
                    <canvas id="categoryInventoryChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="cc-card p-4 h-100">
                <h2 class="h6 fw-bold mb-1">Stock Availability Ratio</h2>
                <div class="small text-muted mb-3">Current demo catalog distribution</div>
                <div style="height: 230px;">
                    <canvas id="availabilityChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Stock Updates & Recently Added Medicines --}}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="cc-card overflow-hidden h-100">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Recent Stock Updates</h2>
                    <a href="{{ route('admin.stock-updates.index') }}" class="small text-success text-decoration-none fw-semibold">
                        View All Logs
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table cc-table">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentStockUpdates as $update)
                                <tr>
                                    <td class="fw-semibold small">{{ $update->medicine_name_snapshot }}</td>
                                    <td class="small text-muted text-capitalize">{{ str_replace('_', ' ', $update->action) }}</td>
                                    <td>
                                        @if($update->new_status)
                                            <x-status-badge :status="$update->new_status" />
                                        @else
                                            <span class="badge text-bg-light border text-muted">Removed</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted tabular-nums">{{ $update->created_at->format('d M, h:i A') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">No stock updates recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="cc-card overflow-hidden h-100">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Recently Added Medicines</h2>
                    <a href="{{ route('admin.medicines.index') }}" class="small text-success text-decoration-none fw-semibold">
                        Manage All
                    </a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($recentMedicines as $medicine)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2.5">
                            <div>
                                <div class="fw-semibold small text-dark">{{ $medicine->medicine_name }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    {{ $medicine->category->name ?? 'General' }} · ₹{{ number_format((float) $medicine->price, 2) }}
                                </div>
                            </div>
                            <x-status-badge :status="$medicine->availability_status" />
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">No medicines added yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const categoryCtx = document.getElementById('categoryInventoryChart');
    if (categoryCtx) {
        new Chart(categoryCtx, {
            type: 'bar',
            data: {
                labels: @json($categoryStats->pluck('name')),
                datasets: [
                    {
                        label: 'Available',
                        data: @json($categoryStats->pluck('available_count')),
                        backgroundColor: '#198754',
                        borderRadius: 4,
                    },
                    {
                        label: 'Out of Stock',
                        data: @json($categoryStats->pluck('out_of_stock_count')),
                        backgroundColor: '#dc3545',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                },
                scales: {
                    x: { stacked: true, ticks: { font: { size: 11 } } },
                    y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }

    const availabilityCtx = document.getElementById('availabilityChart');
    if (availabilityCtx) {
        new Chart(availabilityCtx, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'Out of Stock'],
                datasets: [{
                    data: [{{ $availableMedicines }}, {{ $outOfStockMedicines }}],
                    backgroundColor: ['#198754', '#dc3545'],
                    borderWidth: 1,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
});
</script>
@endpush
