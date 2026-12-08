@extends('layouts.admin')

@section('title', 'Website Preview')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <div>
            <h1 class="h4 fw-bold mb-1">Public Website Preview</h1>
            <p class="small text-muted mb-0">Inspect the live public portal across desktop, tablet, and mobile viewports.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="Viewport Switcher">
                <button type="button" class="btn btn-outline-secondary active" data-preview-width="100%">
                    <i class="fa-solid fa-desktop me-1"></i> Desktop
                </button>
                <button type="button" class="btn btn-outline-secondary" data-preview-width="768px">
                    <i class="fa-solid fa-tablet-screen-button me-1"></i> Tablet
                </button>
                <button type="button" class="btn btn-outline-secondary" data-preview-width="390px">
                    <i class="fa-solid fa-mobile-screen-button me-1"></i> Mobile
                </button>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-cc-primary btn-sm">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open in New Tab
            </a>
        </div>
    </div>

    <div class="cc-card p-3 bg-light text-center">
        <iframe id="websitePreviewFrame"
                src="{{ route('home') }}"
                title="Public Website Preview"
                class="border rounded bg-white mx-auto d-block"
                style="width: 100%; height: 74vh; transition: width 0.2s ease;"></iframe>
    </div>
@endsection
