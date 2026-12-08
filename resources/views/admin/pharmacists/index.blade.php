@extends('layouts.admin')

@section('title', 'Pharmacist Profile Management')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Pharmacist Profile Management</h1>
            <p class="small text-muted mb-0">Add, edit, or update registered pharmacist credentials displayed on the public website.</p>
        </div>
        <a href="{{ route('admin.pharmacists.create') }}" class="btn btn-cc-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Pharmacist
        </a>
    </div>

    <div class="row g-3">
        @forelse($pharmacists as $pharmacist)
            <div class="col-lg-6">
                <div class="cc-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex gap-3 align-items-start">
                        <img src="{{ $pharmacist->photo_url }}" alt="{{ $pharmacist->full_name }}"
                             class="rounded border object-fit-cover flex-shrink-0" style="width: 88px; height: 88px;">
                        <div class="flex-grow-1">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                <div>
                                    <h2 class="h5 fw-bold mb-0">{{ $pharmacist->full_name }}</h2>
                                    <div class="small text-success fw-semibold">{{ $pharmacist->qualification }}</div>
                                </div>
                                <div class="d-flex gap-1">
                                    @if($pharmacist->is_primary)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Primary</span>
                                    @endif
                                    @if(! $pharmacist->is_active)
                                        <span class="badge text-bg-light border text-muted">Hidden</span>
                                    @endif
                                </div>
                            </div>
                            <div class="small text-muted mt-2">
                                <strong>Reg. No:</strong> <span class="tabular-nums">{{ $pharmacist->registration_number }}</span>
                            </div>
                            @if($pharmacist->pharmacy_association)
                                <div class="small text-muted">{{ $pharmacist->pharmacy_association }}</div>
                            @endif
                            <p class="small text-muted mt-2 mb-0">
                                {{ \Illuminate\Support\Str::limit($pharmacist->professional_profile, 140) }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3">
                        <a href="{{ route('admin.pharmacists.edit', $pharmacist) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fa-solid fa-pen me-1"></i> Edit Profile
                        </a>
                        <form method="POST" action="{{ route('admin.pharmacists.destroy', $pharmacist) }}"
                              data-confirm="Delete pharmacist profile for {{ $pharmacist->full_name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-trash me-1"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="cc-card p-5 text-center text-muted">No pharmacist profiles configured yet.</div>
            </div>
        @endforelse
    </div>
@endsection
