<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — {{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/citycare.css') }}" rel="stylesheet">
</head>
<body class="cc-admin-body d-flex align-items-center justify-content-center p-3">
    <div class="w-100" style="max-width: 430px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center cc-brand-mark mb-2" style="width: 48px; height: 48px; font-size: 1.35rem;">
                <i class="fa-solid fa-notes-medical"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">{{ $storeProfile->store_name ?? 'CityCare Medical Store' }}</h1>
            <p class="small text-muted mb-0">Store Administration &amp; Compliance Console</p>
        </div>

        <div class="cc-card p-4">
            <h2 class="h5 fw-bold mb-3">Administrator Sign In</h2>

            <x-alert />

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required autofocus
                           placeholder="admin@citycare-demo.in">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required
                           placeholder="Enter administrator password">
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">
                        Keep me signed in on this device
                    </label>
                </div>

                <button type="submit" class="btn btn-cc-primary w-100">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Sign In to Dashboard
                </button>
            </form>
        </div>

        <div class="cc-demo-notice mt-3 small">
            <div class="fw-semibold mb-1"><i class="fa-solid fa-key me-1"></i> Demo Admin Credentials</div>
            <div>Email: <code>admin@citycare-demo.in</code></div>
            <div>Password: <code>CityCare@2026</code></div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="small text-muted text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Return to Public Website
            </a>
        </div>
    </div>
</body>
</html>
