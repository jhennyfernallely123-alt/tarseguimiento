@props([
    'title' => 'Bienvenido',
    'subtitle' => '',
    'ctaText' => 'Contáctenos',
    'ctaUrl' => '#contact',
    'image' => null,
])

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-{{ $image ? '6' : '12' }} text-center {{ $image ? 'text-lg-start' : '' }}">
                <h1 class="display-4 fw-bold mb-3">{{ $title }}</h1>
                @if($subtitle)
                    <p class="lead mb-4">{{ $subtitle }}</p>
                @endif
                @if($ctaText && $ctaUrl)
                    <a href="{{ $ctaUrl }}" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold">
                        {{ $ctaText }} <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @endif
                {{ $slot }}
            </div>
            @if($image)
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="{{ $image }}" alt="{{ $title }}" class="img-fluid rounded-3 shadow-lg"
                         onerror="this.style.display='none'">
                </div>
            @endif
        </div>
    </div>
</section>
