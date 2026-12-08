@props([
    'message' => 'All store details, registration numbers, drug licenses, medicines, and prices shown on this website are DEMO SAMPLE DATA for presentation purposes only.',
])

<div {{ $attributes->merge(['class' => 'cc-demo-notice d-flex align-items-start gap-2']) }} role="note">
    <i class="fa-solid fa-circle-info mt-1 flex-shrink-0"></i>
    <div>
        <strong class="me-1">Demo Sample Notice:</strong> {{ $message }}
    </div>
</div>
