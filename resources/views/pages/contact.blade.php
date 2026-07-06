@extends('layouts.app')

@section('title', 'Contacto - TARSEGUIMIENTOGPS')

@section('content')
    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h1 class="display-4 fw-bold">Contáctenos</h1>
            <p class="lead">Estamos listos para atenderle</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row g-5">
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Envíenos un mensaje</h3>
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                        </div>
                    @endif
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <x-form-input name="name" label="Nombre completo" placeholder="Su nombre" required />
                        <x-form-input name="email" label="Correo electrónico" type="email" placeholder="correo@ejemplo.com" required />
                        <x-form-input name="phone" label="Teléfono" type="tel" placeholder="300 436 0732" />
                        <x-form-textarea name="message" label="Mensaje" placeholder="Escriba su mensaje..." rows="5" required />
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 mt-2">
                            <i class="bi bi-send me-2"></i>Enviar mensaje
                        </button>
                    </form>
                </div>
                <div class="col-lg-6">
                    <h3 class="fw-bold mb-4">Información de contacto</h3>
                    <div class="contact-info-card d-flex align-items-start mb-3">
                        <div class="icon-circle flex-shrink-0">
                            <i class="bi bi-telephone"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="fw-bold mb-1">Teléfono</h6>
                            <a href="tel:3004360732" class="text-decoration-none text-dark">300 436 0732</a>
                        </div>
                    </div>
                    <div class="contact-info-card d-flex align-items-start mb-3">
                        <div class="icon-circle flex-shrink-0">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="fw-bold mb-1">Correo Electrónico</h6>
                            <a href="mailto:tarseguimientogps@gmail.com" class="text-decoration-none text-dark">tarseguimientogps@gmail.com</a>
                        </div>
                    </div>
                    <div class="contact-info-card d-flex align-items-start mb-3">
                        <div class="icon-circle flex-shrink-0">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="fw-bold mb-1">Dirección</h6>
                            <p class="mb-1">Edificio Status, Cl. 21 #8-27 Ofi 503</p>
                            <p class="mb-0">Pereira, Risaralda, Colombia</p>
                        </div>
                    </div>

                    {{-- Mapa embebido --}}
                    <div class="mt-4">
                        <div class="rounded-4 overflow-hidden shadow-sm">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.450169822633!2d-75.6959124!3d4.8136958!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3887477f2fdb33%3A0xe5865d72a5c60119!2sTrazabilidad%20Analisis%20de%20Riesgos%20%7C%20TarSeguimientoGps!5e0!3m2!1ses!2sco!4v1"
                                width="100%"
                                height="280"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Ubicación TARSEGUIMIENTOGPS">
                            </iframe>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-4 bg-light">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-1">TARSEGUIMIENTOGPS</h5>
                            <p class="text-muted mb-0 small">Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga a nivel nacional.</p>
                        </div>
                        <hr class="my-3">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="fw-semibold small text-nowrap">Síganos:</span>
                            <a href="https://www.instagram.com/tarseguimientogps" target="_blank" rel="noopener"
                               class="btn btn-outline-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/jairo-rincon-gomez-32a15575/" target="_blank" rel="noopener"
                               class="btn btn-outline-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://wa.link/n3jzrs" target="_blank" rel="noopener"
                               class="btn btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:44px;height:44px;">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt text-primary fs-5"></i>
                            <span class="small">Edificio Status, Cl. 21 #8-27 Ofi 503, Pereira</span>
                            <a href="https://www.google.com/maps/place/Trazabilidad+Analisis+de+Riesgos+%7C+TarSeguimientoGps/@4.8136828,-75.7062859,15z/data=!4m6!3m5!1s0x8e3887477f2fdb33:0xe5865d72a5c60119!8m2!3d4.8136958!4d-75.6959124!16s%2Fg%2F11ldsyrjpc?entry=ttu&g_ep=EgoyMDI2MDYyOS4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary rounded-pill ms-auto">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Mapa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
