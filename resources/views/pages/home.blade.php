@extends('layouts.app')

@section('title', 'TARSEGUIMIENTOGPS - Trazabilidad y Monitoreo GPS')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section"
             style="background: linear-gradient(135deg, rgba(34,100,207,0.85), rgba(34,129,207,0.85)),
                     url('{{ asset('assets/images/fondo1.png') }}') center center / cover no-repeat;">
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

    <!-- Location Section -->
    <section id="location-section" class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title display-6 fw-bold">¿Dónde nos ubicamos?</h2>
                <p class="section-subtitle">Estamos en Pereira, Risaralda para atenderle</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="map-card">
                        <div class="map-card-frame">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.450169822633!2d-75.6959124!3d4.8136958!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3887477f2fdb33%3A0xe5865d72a5c60119!2sTrazabilidad%20Analisis%20de%20Riesgos%20%7C%20TarSeguimientoGps!5e0!3m2!1ses!2sco!4v1"
                                width="100%"
                                height="450"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                title="Ubicación TARSEGUIMIENTOGPS">
                            </iframe>
                        </div>
                        <a href="https://www.google.com/maps/place/Trazabilidad+Analisis+de+Riesgos+%7C+TarSeguimientoGps/@4.8136828,-75.7062859,15z/data=!4m6!3m5!1s0x8e3887477f2fdb33:0xe5865d72a5c60119!8m2!3d4.8136958!4d-75.6959124!16s%2Fg%2F11ldsyrjpc?entry=ttu&g_ep=EgoyMDI2MDYyOS4wIKXMDSoASAFQAw%3D%3D"
                           target="_blank" rel="noopener" class="map-card-footer">
                            <div class="row align-items-center g-2">
                                <div class="col-md-7">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="map-card-pin">
                                            <i class="bi bi-geo-alt-fill"></i>
                                        </span>
                                        <div>
                                            <strong>TARSEGUIMIENTOGPS</strong>
                                            <p class="mb-0 small text-muted">Edificio Status, Cl. 21 #8-27 Ofi 503, Pereira, Risaralda</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 text-md-end mt-2 mt-md-0">
                                    <span class="btn btn-primary rounded-pill px-4">
                                        <i class="bi bi-box-arrow-up-right me-2"></i>Abrir en Google Maps
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Proposal Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="section-title display-6 fw-bold">Nuestra Propuesta</h2>
                <p class="section-subtitle">Conozca nuestros servicios y tarifas en detalle</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="proposal-card text-center">
                        <div class="proposal-icon">
                            <i class="bi bi-filetype-pdf"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Propuesta General de Servicios</h4>
                        <p class="text-muted mb-4">
                            Descargue nuestro documento completo con toda la información sobre
                            trazabilidad, análisis de riesgos y monitoreo de carga a nivel nacional.
                        </p>
                        <a href="https://0037.cdnchimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/propuesta_general.pdf"
                           target="_blank" rel="noopener"
                           class="btn btn-danger btn-lg rounded-pill px-5 fw-semibold shadow-sm">
                            <i class="bi bi-download me-2"></i>Descargar Propuesta
                        </a>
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
