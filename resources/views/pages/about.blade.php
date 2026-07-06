@extends('layouts.app')

@section('title', 'Nosotros - TARSEGUIMIENTOGPS')

@section('content')
    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h1 class="display-4 fw-bold">Nosotros</h1>
            <p class="lead">Trayectoria y compromiso con la seguridad de su carga</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="section-title fw-bold mb-4">¿Quiénes somos?</h2>
                    <p class="fs-5 text-muted" style="line-height: 1.8">
                        En <strong>TARSEGUIMIENTOGPS</strong> somos una empresa especializada en seguridad
                        para el transporte terrestre de carga. Brindamos soluciones de trazabilidad, análisis
                        de riesgos y monitoreo constante para garantizar la integridad de sus despachos
                        a nivel nacional.
                    </p>
                    <p class="fs-5 text-muted" style="line-height: 1.8">
                        Contamos con una central de monitoreo con acceso a internet, interactuando con
                        plataformas satelitales y de transporte, proporcionando ubicación en tiempo real
                        mediante sistema GPS de cada vehículo autorizado.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h4 class="fw-bold">Misión</h4>
                        <p class="text-muted">Ofrecer servicios de seguimiento y trazabilidad de carga con los más altos estándares de seguridad y tecnología GPS.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-binoculars"></i>
                        </div>
                        <h4 class="fw-bold">Visión</h4>
                        <p class="text-muted">Ser la empresa líder en monitoreo y trazabilidad de carga en Colombia, reconocida por nuestra innovación y compromiso.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon mx-auto mb-3">
                            <i class="bi bi-heart"></i>
                        </div>
                        <h4 class="fw-bold">Valores</h4>
                        <p class="text-muted">Compromiso, responsabilidad, innovación y trabajo en equipo para proteger su mercancía.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
