@props(['active' => 'home'])

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="TARSEGUIMIENTOGPS" height="45"
                 onerror="this.style.display='none'"
                 class="me-2">
            <span class="text-primary">TARSEGUIMIENTOGPS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link {{ $active === 'home' ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">
                        Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $active === 'about' ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">
                        Nosotros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $active === 'services' ? 'active fw-semibold' : '' }}" href="{{ route('services') }}">
                        Servicios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ $active === 'contact' ? 'active fw-semibold' : '' }}" href="{{ route('contact') }}">
                        Contacto
                    </a>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-primary btn-sm rounded-pill px-4 mt-2 mt-lg-0" href="https://wa.link/n3jzrs" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1"></i> 300 436 0732
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
