@extends('layouts.app')

@section('title', 'Dashboard - Administración')

@section('content')
    <section class="py-5 bg-light">
        <div class="container py-4">
            <h1 class="fw-bold mb-4">Panel de Administración</h1>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon">
                                <i class="bi bi-people fs-3"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Usuarios</p>
                                <h3 class="fw-bold mb-0">0</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon">
                                <i class="bi bi-envelope fs-3"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Mensajes</p>
                                <h3 class="fw-bold mb-0">0</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm p-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="feature-icon">
                                <i class="bi bi-truck fs-3"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-0 small">Vehículos</p>
                                <h3 class="fw-bold mb-0">0</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
