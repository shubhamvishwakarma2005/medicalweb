@extends('layouts.admin')

@section('title', 'Manage Medicines')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Manage Medicines</h1>
            <p class="small text-muted mb-0">Add, edit, search, filter, and manage demo inventory records.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.medicines.export') }}" class="btn btn-cc-outline btn-sm">
                <i class="fa-solid fa-file-csv me-1"></i> Export CSV
            </a>
            <button type="button" class="btn btn-cc-outline btn-sm" data-bs-toggle="modal" data-bs-target="#importCsvModal">
                <i class="fa-solid fa-file-arrow-up me-1"></i> Import CSV
            </button>
            <button type="button" class="btn btn-cc-outline btn-sm" data-bs-toggle="modal" data-bs-target="#categoriesModal">
                <i class="fa-solid fa-layer-group me-1"></i> Categories ({{ $categories->count() }})
            </button>
            <a href="{{ route('admin.medicines.create') }}" class="btn btn-cc-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> Add Medicine
            </a>
        </div>
    </div>

    <div class="cc-card p-3 mb-4">
        <form method="GET" action="{{ route('admin.medicines.index') }}" class="row g-2 align-items-end">
            <div class="col-lg-5">
                <label for="search" class="form-label small fw-semibold mb-1">Search Medicine</label>
                <input type="text" id="search" name="search" value="{{ $search }}" class="form-control"
                       placeholder="Medicine name, generic name, or manufacturer...">
            </div>
            <div class="col-md-5 col-lg-3">
                <label for="category_id" class="form-label small fw-semibold mb-1">Category</label>
                <select id="category_id" name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) $category->id === (string) $categoryId)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label for="availability_status" class="form-label small fw-semibold mb-1">Status</label>
                <select id="availability_status" name="availability_status" class="form-select">
                    <option value="">All</option>
                    <option value="available" @selected($availability === 'available')>Available</option>
                    <option value="out_of_stock" @selected($availability === 'out_of_stock')>Out of Stock</option>
                </select>
            </div>
            <div class="col-md-3 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-cc-primary w-100">Filter</button>
                @if($search !== '' || $categoryId !== '' || $availability !== '')
                    <a href="{{ route('admin.medicines.index') }}" class="btn btn-cc-outline" title="Reset">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <div class="cc-card overflow-hidden">
        <div class="table-responsive">
            <table class="table cc-table table-hover">
                <thead>
                    <tr>
                        <th>Medicine Name</th>
                        <th>Generic Name</th>
                        <th>Category</th>
                        <th>Manufacturer</th>
                        <th>Price (₹)</th>
                        <th>Internal Qty</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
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
                            <td class="small text-muted">{{ $medicine->generic_name }}</td>
                            <td class="small">{{ $medicine->category->name ?? 'General' }}</td>
                            <td class="small">{{ $medicine->manufacturer }}</td>
                            <td class="fw-semibold tabular-nums">₹{{ number_format((float) $medicine->price, 2) }}</td>
                            <td class="small tabular-nums">{{ $medicine->stock_quantity ?? '—' }}</td>
                            <td><x-status-badge :status="$medicine->availability_status" /></td>
                            <td class="small text-muted tabular-nums">
                                {{ $medicine->last_updated_at ? $medicine->last_updated_at->format('d M Y') : $medicine->updated_at->format('d M Y') }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.medicines.edit', $medicine) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.medicines.destroy', $medicine) }}"
                                          data-confirm="Delete medicine '{{ $medicine->medicine_name }}'?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">No medicines found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($medicines->hasPages())
            <div class="p-3 border-top bg-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div class="small text-muted">
                    Showing {{ $medicines->firstItem() }} to {{ $medicines->lastItem() }} of {{ $medicines->total() }} entries
                </div>
                <div>{{ $medicines->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Categories Management Modal --}}
    <div class="modal fade" id="categoriesModal" tabindex="-1" aria-labelledby="categoriesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="categoriesModalLabel">Manage Medicine Categories</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2 mb-4 pb-3 border-bottom">
                        @csrf
                        <div class="col-md-5">
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="New category name *" required>
                        </div>
                        <div class="col-md-5">
                            <input type="text" name="description" class="form-control form-control-sm" placeholder="Short description (optional)">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-sm btn-cc-primary w-100">Add</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr class="small text-muted">
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $cat)
                                    <tr>
                                        <td colspan="2">
                                            <form id="cat-update-{{ $cat->id }}" method="POST" action="{{ route('admin.categories.update', $cat) }}" class="row g-2 align-items-center">
                                                @csrf
                                                @method('PUT')
                                                <div class="col-md-6">
                                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" name="description" value="{{ $cat->description }}" class="form-control form-control-sm" placeholder="Description">
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex gap-1">
                                                <button type="submit" form="cat-update-{{ $cat->id }}" class="btn btn-sm btn-outline-secondary" title="Save">
                                                    <i class="fa-solid fa-check"></i>
                                                </button>
                                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                                      data-confirm="Delete category '{{ $cat->name }}'?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bulk CSV Import Modal --}}
    <div class="modal fade" id="importCsvModal" tabindex="-1" aria-labelledby="importCsvModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5 fw-bold" id="importCsvModalLabel">Bulk Import Medicines (CSV)</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('admin.medicines.import') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            Upload a UTF-8 CSV file matching our standard column format. Existing medicines with matching names will be updated; new ones will be created.
                        </p>
                        <div class="mb-3">
                            <a href="{{ route('admin.medicines.template') }}" class="btn btn-sm btn-cc-outline">
                                <i class="fa-solid fa-download me-1"></i> Download Sample CSV Template
                            </a>
                        </div>
                        <div>
                            <label for="csv_file" class="form-label small fw-semibold">Select CSV File *</label>
                            <input type="file" id="csv_file" name="csv_file" accept=".csv,text/csv" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-cc-outline" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-sm btn-cc-primary">
                            <i class="fa-solid fa-upload me-1"></i> Upload &amp; Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
