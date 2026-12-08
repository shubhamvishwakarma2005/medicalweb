@extends('layouts.admin')

@section('title', 'Drug License Management')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Drug License Management</h1>
            <p class="small text-muted mb-0">Manage retail drug license entries (Form 20 / Form 21) and attached compliance documents.</p>
        </div>
        <a href="{{ route('admin.licenses.create') }}" class="btn btn-cc-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Drug License
        </a>
    </div>

    <div class="cc-card overflow-hidden">
        <div class="table-responsive">
            <table class="table cc-table table-hover">
                <thead>
                    <tr>
                        <th>License Number</th>
                        <th>License Type</th>
                        <th>Holder Name</th>
                        <th>Validity</th>
                        <th>Document</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($licenses as $license)
                        <tr>
                            <td class="fw-bold tabular-nums">{{ $license->license_number }}</td>
                            <td class="small">{{ $license->license_type }}</td>
                            <td class="small">{{ $license->license_holder_name }}</td>
                            <td class="small tabular-nums">
                                {{ $license->issue_date ? $license->issue_date->format('d M Y') : '—' }}
                                &ndash;
                                {{ $license->valid_until ? $license->valid_until->format('d M Y') : '—' }}
                            </td>
                            <td class="small">
                                @if($license->document_url)
                                    <a href="{{ $license->document_url }}" target="_blank" rel="noopener" class="text-success text-decoration-none">
                                        <i class="fa-solid fa-file-lines me-1"></i> View File
                                    </a>
                                @else
                                    <span class="text-muted">None</span>
                                @endif
                            </td>
                            <td>
                                @if($license->is_active)
                                    <span class="cc-badge-available">Active</span>
                                @else
                                    <span class="badge text-bg-light border text-muted">Inactive</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.licenses.edit', $license) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}"
                                          data-confirm="Delete drug license {{ $license->license_number }}? This action cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No drug licenses added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
