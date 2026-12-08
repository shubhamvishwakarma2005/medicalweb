@extends('layouts.admin')

@section('title', 'Stock Updates & Audit Log')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Stock Updates</h1>
            <p class="small text-muted mb-0">Quickly toggle availability or update internal quantities, and review the full stock update log.</p>
        </div>
        <a href="{{ route('medicines') }}" target="_blank" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Public Stock Page
        </a>
    </div>

    {{-- Quick Stock Update Panel --}}
    <div class="cc-card overflow-hidden mb-4">
        <div class="p-3 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <h2 class="h6 fw-bold mb-0">Quick Stock Status Update</h2>
            <form method="GET" action="{{ route('admin.stock-updates.index') }}" class="d-flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" style="width: 200px;" placeholder="Search medicine...">
                <select name="availability_status" class="form-select form-select-sm" style="width: 150px;">
                    <option value="">All Statuses</option>
                    <option value="available" @selected(($availability ?? '') === 'available')>Available</option>
                    <option value="out_of_stock" @selected(($availability ?? '') === 'out_of_stock')>Out of Stock</option>
                </select>
                <button type="submit" class="btn btn-sm btn-cc-primary">Filter</button>
                @if($search !== '' || ($availability ?? '') !== '')
                    <a href="{{ route('admin.stock-updates.index') }}" class="btn btn-sm btn-cc-outline">Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table cc-table">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Current Status</th>
                        <th>Update Status</th>
                        <th>Internal Qty</th>
                        <th>Note</th>
                        <th class="text-end">Save</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($medicines as $medicine)
                        <tr>
                            <td>
                                <div class="fw-semibold small text-dark">{{ $medicine->medicine_name }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $medicine->category->name ?? 'General' }}</div>
                            </td>
                            <td><x-status-badge :status="$medicine->availability_status" /></td>
                            <td colspan="4">
                                <form method="POST" action="{{ route('admin.stock-updates.update', $medicine) }}" class="row g-2 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <div class="col-md-3">
                                        <select name="availability_status" class="form-select form-select-sm">
                                            <option value="available" @selected($medicine->availability_status === 'available')>Available</option>
                                            <option value="out_of_stock" @selected($medicine->availability_status === 'out_of_stock')>Out of Stock</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" name="stock_quantity" min="0" value="{{ $medicine->stock_quantity }}"
                                               class="form-control form-control-sm" placeholder="Qty">
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="notes" class="form-control form-control-sm"
                                               placeholder="Update note (optional)">
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <button type="submit" class="btn btn-sm btn-cc-primary w-100">Update</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">No medicines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($medicines->hasPages())
            <div class="p-3 border-top bg-light">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>

    {{-- Stock Update History Log --}}
    <div class="cc-card overflow-hidden">
        <div class="p-3 border-bottom">
            <h2 class="h6 fw-bold mb-0">Stock Update History</h2>
        </div>
        <div class="table-responsive">
            <table class="table cc-table">
                <thead>
                    <tr>
                        <th>Date &amp; Time</th>
                        <th>Medicine</th>
                        <th>Action</th>
                        <th>Previous &rarr; New Status</th>
                        <th>Quantity</th>
                        <th>Notes</th>
                        <th>Updated By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockLogs as $log)
                        <tr>
                            <td class="small text-muted tabular-nums">{{ $log->created_at->format('d M Y, h:i A') }}</td>
                            <td class="fw-semibold small">{{ $log->medicine_name_snapshot }}</td>
                            <td class="small text-capitalize">{{ str_replace('_', ' ', $log->action) }}</td>
                            <td class="small">
                                <span class="text-muted">{{ $log->previous_status ? str_replace('_', ' ', $log->previous_status) : '—' }}</span>
                                &rarr;
                                <span class="fw-semibold">{{ $log->new_status ? str_replace('_', ' ', $log->new_status) : 'removed' }}</span>
                            </td>
                            <td class="small tabular-nums">
                                {{ $log->previous_quantity ?? '—' }} &rarr; {{ $log->new_quantity ?? '—' }}
                            </td>
                            <td class="small text-muted">{{ $log->notes }}</td>
                            <td class="small">{{ $log->user->name ?? 'System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted small">No stock update logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stockLogs->hasPages())
            <div class="p-3 border-top bg-light">
                {{ $stockLogs->links() }}
            </div>
        @endif
    </div>
@endsection
