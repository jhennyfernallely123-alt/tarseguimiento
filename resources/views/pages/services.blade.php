@extends('layouts.app')

@section('title', 'Servicios - TARSEGUIMIENTOGPS')

@section('content')
    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h1 class="display-4 fw-bold">Servicios</h1>
            <p class="lead">Soluciones integrales para la seguridad de su carga</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <x-card title="Monitoreo GPS en Tiempo Real" icon="satellite">
                        Ubicación en tiempo real de cada vehículo autorizado mediante sistema GPS
                        con acceso a través de plataforma web desde cualquier lugar.
                    </x-card>
                </div>
                <div class="col-md-6 col-lg-4">
                    <x-card title="Trazabilidad de Despachos" icon="signpost-2">
                        Seguimiento completo de sus despachos con registro detallado de rutas,
                        tiempos y geolocalización desde la central de monitoreo.
                    </x-card>
                </div>
                <div class="col-md-6 col-lg-4">
                    <x-card title="Análisis de Riesgos" icon="shield-exclamation">
                        Identificación y mitigación de riesgos inherentes a la operación de
                        transporte de carga a nivel nacional.
                    </x-card>
                </div>
                <div class="col-md-6 col-lg-4">
                    <x-card title="Central de Monitoreo" icon="display">
                        Central de monitoreo con acceso a internet, interactuando con plataformas
                        satelitales y de transporte 24/7.
                    </x-card>
                </div>
                <div class="col-md-6 col-lg-4">
                    <x-card title="Cumplimiento Normativo" icon="file-check">
                        Reporte de tiempos logísticos y geolocalización ante el Ministerio de
                        Transporte, asegurando el cumplimiento normativo.
                    </x-card>
                </div>
                <div class="col-md-6 col-lg-4">
                    <x-card title="Seguridad Especializada" icon="shield-check">
                        Servicio complementario de transporte terrestre de carga en seguridad
                        especializada para su tranquilidad.
                    </x-card>
                </div>
            </div>
        </div>
    </section>

    <!-- PDF Download Section -->
    <section class="py-5 bg-light">
        <div class="container py-4 text-center">
            <h2 class="section-title fw-bold mb-4">Descargue nuestra propuesta</h2>
            <p class="lead text-muted mb-4">Conozca todos nuestros servicios en detalle</p>
            <a href="https://0037.cdnchimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/propuesta_general.pdf"
               target="_blank" class="btn btn-primary btn-lg rounded-pill px-5" rel="noopener">
                <i class="bi bi-filetype-pdf me-2"></i>DESCARGA NUESTRA PROPUESTA GENERAL
            </a>
        </div>
    </section>
@endsection
