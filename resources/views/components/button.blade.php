@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
])

@php
    $sizeClasses = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];
    $btnClass = "btn btn-{$variant} {$sizeClasses[$size]} rounded-pill fw-semibold";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $btnClass]) }}>
        @if($icon)<i class="bi bi-{{ $icon }} me-2"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $btnClass]) }}>
        @if($icon)<i class="bi bi-{{ $icon }} me-2"></i>@endif
        {{ $slot }}
    </button>
@endif
