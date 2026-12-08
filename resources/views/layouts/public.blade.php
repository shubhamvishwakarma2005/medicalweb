<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($storeProfile->store_name ?? 'CityCare Medical Store') . ' — Healthcare & Pharmacy Information')</title>
    <meta name="description" content="@yield('meta_description', 'Demo pharmacy website and digital compliance portal for CityCare Medical Store, Gomti Nagar, Lucknow.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/citycare.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <x-public-header :storeProfile="$storeProfile" />

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <x-public-footer :storeProfile="$storeProfile" />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/citycare.js') }}"></script>
    @stack('scripts')
</body>
</html>
