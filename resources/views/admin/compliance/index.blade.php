@extends('layouts.admin')

@section('title', 'Digital Compliance Checklist')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Digital Compliance Checklist</h1>
            <p class="small text-muted mb-0">
                Internal pharmacy readiness checklist and license validity tracker (Demo self-audit tool — not an official regulatory certification).
            </p>
        </div>
        <a href="{{ route('admin.licenses.index') }}" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-file-contract me-1"></i> Manage Drug Licenses
        </a>
    </div>

    {{-- License Validity Alert Strip --}}
    @if($expiringLicenses->isNotEmpty())
        <div class="alert alert-warning border mb-4" role="alert">
            <div class="fw-bold small mb-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> License Validity Attention</div>
            <ul class="mb-0 small ps-3">
                @foreach($expiringLicenses as $lic)
                    <li>
                        <strong>{{ $lic->license_number }}</strong> ({{ $lic->license_type }}) —
                        valid until <span class="tabular-nums">{{ $lic->valid_until->format('d M Y') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Strip --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <span class="small text-muted">Marked Compliant (Internal)</span>
                <span class="h4 fw-bold text-success mb-0 tabular-nums">{{ $compliantCount }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <span class="small text-muted">Attention Needed</span>
                <span class="h4 fw-bold text-danger mb-0 tabular-nums">{{ $attentionCount }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="cc-stat-card d-flex justify-content-between align-items-center">
                <span class="small text-muted">Pending Review</span>
                <span class="h4 fw-bold text-secondary mb-0 tabular-nums">{{ $pendingCount }}</span>
            </div>
        </div>
    </div>

    {{-- Add New Checklist Item --}}
    <div class="cc-card p-4 mb-4">
        <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Add Internal Audit / Compliance Check</h2>
        <form method="POST" action="{{ route('admin.compliance.store') }}" class="row g-2 align-items-end">
            @csrf
            <div class="col-lg-4">
                <label class="form-label small fw-semibold mb-1">Checklist Item Title *</label>
                <input type="text" name="title" class="form-control form-control-sm" required placeholder="e.g., Narcotic & Psychotropic Safe Check">
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Category *</label>
                <input type="text" name="category" class="form-control form-control-sm" required placeholder="e.g., Storage">
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Status *</label>
                <select name="status" class="form-select form-select-sm" required>
                    <option value="pending">Pending</option>
                    <option value="compliant">Compliant</option>
                    <option value="attention_needed">Attention Needed</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-2">
                <label class="form-label small fw-semibold mb-1">Next Review</label>
                <input type="date" name="next_review_date" class="form-control form-control-sm">
            </div>
            <div class="col-lg-2">
                <button type="submit" class="btn btn-sm btn-cc-primary w-100">Add Check</button>
            </div>
        </form>
    </div>

    {{-- Checklist Table --}}
    <div class="cc-card overflow-hidden">
        <div class="table-responsive">
            <table class="table cc-table">
                <thead>
                    <tr>
                        <th>Check Item &amp; Category</th>
                        <th>Status</th>
                        <th>Last Checked</th>
                        <th>Next Review</th>
                        <th>Remarks</th>
                        <th class="text-end">Save / Remove</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($checks as $check)
                        <tr>
                            <td>
                                <div class="fw-semibold small text-dark">{{ $check->title }}</div>
                                <div class="text-muted" style="font-size: 0.78rem;">{{ $check->category }}</div>
                            </td>
                            <td colspan="4">
                                <form id="compliance-update-{{ $check->id }}" method="POST" action="{{ route('admin.compliance.update', $check) }}" class="row g-2 align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <div class="col-md-3">
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="compliant" @selected($check->status === 'compliant')>Compliant</option>
                                            <option value="attention_needed" @selected($check->status === 'attention_needed')>Attention Needed</option>
                                            <option value="pending" @selected($check->status === 'pending')>Pending</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" name="last_checked_at" value="{{ $check->last_checked_at?->format('Y-m-d') }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="date" name="next_review_date" value="{{ $check->next_review_date?->format('Y-m-d') }}" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="remarks" value="{{ $check->remarks }}" class="form-control form-control-sm" placeholder="Remarks">
                                    </div>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="submit" form="compliance-update-{{ $check->id }}" class="btn btn-sm btn-cc-primary" title="Save">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.compliance.destroy', $check) }}"
                                          data-confirm="Remove checklist item '{{ $check->title }}'?">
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
                            <td colspan="6" class="text-center py-4 text-muted small">No compliance checklist items configured.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
