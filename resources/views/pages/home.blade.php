@extends('layouts.app')

@section('title', 'TARSEGUIMIENTOGPS - Trazabilidad y Monitoreo GPS')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge bg-light text-primary mb-3 px-3 py-2 fs-6 rounded-pill">
                        <i class="bi bi-shield-check me-1"></i> Seguridad Especializada
                    </span>
                    <h1 class="display-4 fw-bold mb-3">
                        Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga
                    </h1>
                    <p class="lead mb-4 fs-5">
                        Servicio complementario de transporte terrestre de carga con seguimiento GPS
                        y monitoreo en tiempo real a nivel nacional.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold">
                            Solicitar Información <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                        <a href="#video-section" class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                            <i class="bi bi-play-circle me-2"></i> Ver Video
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <img src="{{ asset('assets/images/hero-tracking.svg') }}"
                         alt="Monitoreo GPS" class="img-fluid"
                         onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title display-6 fw-bold">¿Por qué elegirnos?</h2>
                <p class="section-subtitle">Soluciones integrales para la seguridad de su carga</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4 text-center">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-satellite"></i>
                        </div>
                        <h5 class="fw-bold">Monitoreo Satelital</h5>
                        <p class="text-muted mb-0">Ubicación en tiempo real mediante sistema GPS de cada vehículo autorizado.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4 text-center">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h5 class="fw-bold">Minimización de Riesgos</h5>
                        <p class="text-muted mb-0">Reducción de riesgos inherentes a la operación de transporte de carga.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card h-100 p-4 text-center">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-file-check"></i>
                        </div>
                        <h5 class="fw-bold">Cumplimiento Normativo</h5>
                        <p class="text-muted mb-0">Reporte de tiempos logísticos y geolocalización ante el Ministerio de Transporte.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Description Section -->
    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="section-title display-6 fw-bold mb-4">
                        ¡Su empresa de seguimiento y trazabilidad de la carga a nivel nacional!
                    </h2>
                    <p class="lead fs-5 text-muted" style="line-height: 1.8">
                        Prestamos servicio complementario de transporte terrestre de carga en seguridad especializada,
                        con el seguimiento y trazabilidad de sus despachos a través de una dirección web, desde una
                        central de monitoreo con acceso a internet, interactuando con plataformas satelitales y
                        plataformas de transporte, dando una ubicación real mediante el sistema GPS de cada vehículo
                        autorizado, con el fin de minimizar riesgos inherentes a la operación de transporte.
                    </p>
                    <p class="lead fs-5 text-muted mt-3" style="line-height: 1.8">
                        De igual manera optimizamos el servicio de seguimiento de la carga en el cumplimiento normativo
                        ante el Ministerio de Transporte con el reporte de tiempos logísticos y geolocalización de sus
                        vehículos, asegurando su operación la trazabilidad exacta en los tiempos de cargue y descargue.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section id="video-section" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title display-6 fw-bold">Conozca nuestro servicio</h2>
                <p class="section-subtitle">Vea cómo trabajamos para proteger su carga</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="ratio ratio-16x9 shadow-lg rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/B_9PUUpMIBE"
                                title="Video TARSEGUIMIENTOGPS"
                                allowfullscreen
                                class="rounded-3">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h2 class="display-6 fw-bold mb-3">¿Listo para proteger su carga?</h2>
            <p class="lead mb-4">Contáctenos hoy y reciba una propuesta personalizada</p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold">
                    <i class="bi bi-envelope me-2"></i>Contáctenos
                </a>
                <a href="https://wa.link/n3jzrs" target="_blank" class="btn btn-success btn-lg rounded-pill px-5 fw-semibold">
                    <i class="bi bi-whatsapp me-2"></i>WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
