@props(['storeProfile' => null])

<header class="cc-admin-topbar no-print">
    <div class="d-flex align-items-center gap-3">
        <button type="button" id="sidebarToggle" class="btn btn-sm btn-outline-secondary" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="d-flex align-items-center gap-2">
            <span class="cc-brand-mark" style="width: 32px; height: 32px; font-size: 0.9rem;">
                <i class="fa-solid fa-notes-medical"></i>
            </span>
            <div>
                <div class="fw-bold font-heading small text-dark">{{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">Admin &amp; Compliance Console</div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-cc-outline d-none sm:inline-flex d-sm-inline-flex align-items-center gap-1">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> View Website
        </a>
        <div class="dropdown">
            <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-user-shield text-success"></i>
                <span class="d-none d-md-inline">{{ auth()->user()->name ?? 'Admin' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text small text-muted">{{ auth()->user()->email ?? '' }}</span>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item small" href="{{ route('admin.store-profile.edit') }}">
                        <i class="fa-solid fa-store me-2"></i> Store Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item small" href="{{ route('admin.password.edit') }}">
                        <i class="fa-solid fa-key me-2"></i> Change Password
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item small text-danger">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
