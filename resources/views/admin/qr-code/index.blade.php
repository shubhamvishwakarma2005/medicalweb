@extends('layouts.admin')

@section('title', 'QR Code Generator')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h1 class="h4 fw-bold mb-1">QR Code Generator</h1>
            <p class="small text-muted mb-0">Generate and download printable QR codes for store counters, compliance boards, and medicine stock access.</p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-cc-outline btn-sm">
            <i class="fa-solid fa-print me-1"></i> Print Counter Card
        </button>
    </div>

    <div class="row g-4">
        <div class="col-lg-5 no-print">
            <div class="cc-card p-4">
                <h2 class="h6 fw-bold border-bottom pb-2 mb-3">Configure Target Link</h2>
                <form method="GET" action="{{ route('admin.qr-code.index') }}">
                    <div class="mb-3">
                        <label for="qrPresetSelect" class="form-label small fw-semibold">Select Store Page or Preset</label>
                        <select id="qrPresetSelect" name="preset" class="form-select">
                            @foreach($presets as $key => $preset)
                                <option value="{{ $key }}" @selected($selectedPreset === $key)>
                                    {{ $preset['label'] }}
                                </option>
                            @endforeach
                            <option value="custom" @selected($selectedPreset === 'custom')>Custom URL</option>
                        </select>
                    </div>

                    <div id="customUrlGroup" class="mb-3" style="display: none;">
                        <label for="custom_label" class="form-label small fw-semibold">Card Title</label>
                        <input type="text" id="custom_label" name="custom_label" class="form-control mb-2"
                               value="{{ request('custom_label') }}" placeholder="e.g., Store WhatsApp Desk">

                        <label for="custom_url" class="form-label small fw-semibold">Custom Target URL</label>
                        <input type="url" id="custom_url" name="custom_url" class="form-control"
                               value="{{ $customUrl }}" placeholder="https://example.com">
                    </div>

                    <button type="submit" class="btn btn-cc-primary w-100">
                        <i class="fa-solid fa-qrcode me-1"></i> Generate QR Code
                    </button>
                </form>

                <hr class="my-4">

                <h3 class="h6 fw-bold mb-2">Available Presets</h3>
                <ul class="list-unstyled d-grid gap-2 small text-muted mb-0">
                    @foreach($presets as $key => $preset)
                        <li class="p-2 rounded border bg-light">
                            <div class="fw-semibold text-dark">{{ $preset['label'] }}</div>
                            <div>{{ $preset['description'] }}</div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="cc-card p-4 p-md-5 text-center bg-white">
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="cc-brand-mark" style="width: 32px; height: 32px; font-size: 0.9rem;">
                        <i class="fa-solid fa-notes-medical"></i>
                    </span>
                    <span class="fw-bold font-heading text-dark">{{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</span>
                </div>
                <h2 class="h5 fw-bold mb-1">{{ $targetLabel }}</h2>
                <p class="small text-muted mb-4">{{ $storeProfile->address ?? 'Gomti Nagar, Lucknow, Uttar Pradesh, India' }}</p>

                <div class="d-inline-block p-3 border rounded bg-white cc-qr-box mb-3">
                    {!! $qrSvg !!}
                </div>

                <div class="small text-muted text-break mb-3">
                    <i class="fa-solid fa-link me-1"></i> {{ $targetUrl }}
                </div>

                <div class="row g-2 text-start border-top pt-3 mb-4 small">
                    <div class="col-sm-6">
                        <div class="text-muted">Drug License (Sample)</div>
                        <div class="fw-semibold text-dark tabular-nums">{{ $primaryLicense->license_number ?? 'DEMO-UP-LKO-20-2026' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Registered Pharmacist</div>
                        <div class="fw-semibold text-dark">
                            {{ $primaryPharmacist->full_name ?? 'Amit Sharma' }}
                            ({{ $primaryPharmacist->registration_number ?? 'DEMO-UP-2026-001' }})
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2 no-print">
                    <a href="{{ route('admin.qr-code.download', ['url' => $targetUrl, 'format' => 'png', 'label' => $targetLabel]) }}"
                       class="btn btn-cc-primary btn-sm">
                        <i class="fa-solid fa-download me-1"></i> Download PNG
                    </a>
                    <a href="{{ route('admin.qr-code.download', ['url' => $targetUrl, 'format' => 'svg', 'label' => $targetLabel]) }}"
                       class="btn btn-cc-outline btn-sm">
                        <i class="fa-solid fa-file-code me-1"></i> Download SVG
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
