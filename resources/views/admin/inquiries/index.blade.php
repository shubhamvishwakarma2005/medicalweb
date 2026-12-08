@extends('layouts.admin')

@section('title', 'Customer Inquiries')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h1 class="h4 fw-bold mb-1">Customer Inquiries</h1>
            <p class="small text-muted mb-0">
                General inquiries submitted through the public Contact page.
                @if($newCount > 0)
                    <span class="text-success fw-semibold ms-1">({{ $newCount }} new)</span>
                @endif
            </p>
        </div>

        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" style="width: 160px;">
                <option value="">All Statuses</option>
                <option value="new" @selected($status === 'new')>New</option>
                <option value="reviewed" @selected($status === 'reviewed')>Reviewed</option>
                <option value="resolved" @selected($status === 'resolved')>Resolved</option>
            </select>
            <button type="submit" class="btn btn-sm btn-cc-primary">Filter</button>
            @if($status !== '')
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-cc-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="d-grid gap-3">
        @forelse($inquiries as $inquiry)
            <div class="cc-card p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 border-bottom pb-3 mb-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h2 class="h6 fw-bold mb-0">{{ $inquiry->subject }}</h2>
                            @if($inquiry->status === 'new')
                                <span class="badge bg-success-subtle text-success border border-success-subtle">New</span>
                            @elseif($inquiry->status === 'reviewed')
                                <span class="badge bg-warning-subtle text-dark border">Reviewed</span>
                            @else
                                <span class="badge text-bg-light border text-muted">Resolved</span>
                            @endif
                        </div>
                        <div class="small text-muted mt-1">
                            <strong>{{ $inquiry->name }}</strong> · {{ $inquiry->phone }}
                            @if($inquiry->email)
                                · {{ $inquiry->email }}
                            @endif
                            · <span class="tabular-nums">{{ $inquiry->created_at->format('d M Y, h:i A') }}</span>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}"
                          data-confirm="Delete inquiry from {{ $inquiry->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>

                <p class="small text-dark mb-3">{{ $inquiry->message }}</p>

                <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="row g-2 align-items-end bg-light p-3 rounded border">
                    @csrf
                    @method('PATCH')
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="new" @selected($inquiry->status === 'new')>New</option>
                            <option value="reviewed" @selected($inquiry->status === 'reviewed')>Reviewed</option>
                            <option value="resolved" @selected($inquiry->status === 'resolved')>Resolved</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold mb-1">Internal Notes</label>
                        <input type="text" name="admin_notes" value="{{ $inquiry->admin_notes }}" class="form-control form-control-sm"
                               placeholder="Record call-back or resolution notes...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-cc-primary w-100">Save</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="cc-card p-5 text-center text-muted">No inquiries found.</div>
        @endforelse
    </div>

    @if($inquiries->hasPages())
        <div class="mt-3">
            {{ $inquiries->links() }}
        </div>
    @endif
@endsection
