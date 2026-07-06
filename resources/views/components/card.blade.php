@props([
    'title' => null,
    'image' => null,
    'icon' => null,
    'padding' => true,
    'class' => '',
])

<div {{ $attributes->merge(['class' => "card service-card h-100 border-0 shadow-sm {$class}"]) }}>
    @if($image)
        <img src="{{ $image }}" class="card-img-top rounded-top" alt="{{ $title }}" onerror="this.style.display='none'">
    @endif
    <div class="{{ $padding ? 'card-body p-4' : '' }}">
        @if($icon)
            <div class="card-icon mb-3">
                <i class="bi bi-{{ $icon }}"></i>
            </div>
        @endif
        @if($title)
            <h5 class="card-title fw-bold">{{ $title }}</h5>
        @endif
        <div class="card-text text-muted">
            {{ $slot }}
        </div>
    </div>
</div>
