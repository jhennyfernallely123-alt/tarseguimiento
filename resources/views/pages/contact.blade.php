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
                            <p class="mb-1">Edificio Status, Cl. 21 #8-27 Oficina 503</p>
                            <p class="mb-0">Pereira, Risaralda, Colombia</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Síganos en redes sociales</h6>
                        <div class="d-flex gap-3">
                            <a href="https://www.instagram.com/tarseguimientogps" target="_blank" rel="noopener"
                               class="btn btn-outline-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="bi bi-instagram fs-4"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/jairo-rincon-gomez-32a15575/" target="_blank" rel="noopener"
                               class="btn btn-outline-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="bi bi-linkedin fs-4"></i>
                            </a>
                            <a href="https://wa.link/n3jzrs" target="_blank" rel="noopener"
                               class="btn btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                <i class="bi bi-whatsapp fs-4"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://maps.app.goo.gl/ZuGegi8UM5qE4SNu8" target="_blank" rel="noopener"
                           class="btn btn-outline-primary rounded-pill px-4">
                            <i class="bi bi-geo-alt me-2"></i>Ver en Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
