@props(['status'])

@if($status === \App\Models\Medicine::STATUS_AVAILABLE)
    <span class="cc-badge-available">
        <i class="fa-solid fa-circle-check"></i> Available
    </span>
@else
    <span class="cc-badge-oos">
        <i class="fa-solid fa-circle-xmark"></i> Out of Stock
    </span>
@endif
