@props(['storeProfile' => null])

<aside class="cc-admin-sidebar no-print" aria-label="Admin Navigation">
    <div class="cc-sidebar-heading">Overview</div>
    <a href="{{ route('admin.dashboard') }}" class="cc-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
    </a>

    <div class="cc-sidebar-heading mt-2">Store &amp; Compliance</div>
    <a href="{{ route('admin.store-profile.edit') }}" class="cc-sidebar-link {{ request()->routeIs('admin.store-profile.*') ? 'active' : '' }}">
        <i class="fa-solid fa-store"></i>
        <span>Store Profile</span>
    </a>
    <a href="{{ route('admin.licenses.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.licenses.*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-contract"></i>
        <span>Drug License</span>
    </a>
    <a href="{{ route('admin.pharmacists.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.pharmacists.*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-doctor"></i>
        <span>Pharmacist Profile</span>
    </a>
    <a href="{{ route('admin.compliance.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.compliance.*') ? 'active' : '' }}">
        <i class="fa-solid fa-clipboard-check"></i>
        <span>Compliance Checklist</span>
    </a>

    <div class="cc-sidebar-heading mt-2">Inventory &amp; Desk</div>
    <a href="{{ route('admin.medicines.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.medicines.*') ? 'active' : '' }}">
        <i class="fa-solid fa-pills"></i>
        <span>Manage Medicines</span>
    </a>
    <a href="{{ route('admin.stock-updates.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.stock-updates.*') ? 'active' : '' }}">
        <i class="fa-solid fa-arrows-rotate"></i>
        <span>Stock Updates</span>
    </a>
    @php
        $newInquiryCount = \App\Models\ContactInquiry::where('status', \App\Models\ContactInquiry::STATUS_NEW)->count();
    @endphp
    <a href="{{ route('admin.inquiries.index') }}" class="cc-sidebar-link justify-content-between {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
        <span class="d-flex align-items-center gap-2" style="gap: 0.75rem !important;">
            <i class="fa-solid fa-inbox"></i>
            <span>Customer Inquiries</span>
        </span>
        @if($newInquiryCount > 0)
            <span class="badge bg-success rounded-pill tabular-nums">{{ $newInquiryCount }}</span>
        @endif
    </a>

    <div class="cc-sidebar-heading mt-2">Tools &amp; Account</div>
    <a href="{{ route('admin.qr-code.index') }}" class="cc-sidebar-link {{ request()->routeIs('admin.qr-code.*') ? 'active' : '' }}">
        <i class="fa-solid fa-qrcode"></i>
        <span>QR Code Generator</span>
    </a>
    <a href="{{ route('admin.preview') }}" class="cc-sidebar-link {{ request()->routeIs('admin.preview') ? 'active' : '' }}">
        <i class="fa-solid fa-desktop"></i>
        <span>Website Preview</span>
    </a>
    <a href="{{ route('admin.password.edit') }}" class="cc-sidebar-link {{ request()->routeIs('admin.password.*') ? 'active' : '' }}">
        <i class="fa-solid fa-key"></i>
        <span>Change Password</span>
    </a>

    <hr class="border-secondary my-3 opacity-50">

    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit" class="cc-sidebar-link text-danger-emphasis">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </button>
    </form>
</aside>
