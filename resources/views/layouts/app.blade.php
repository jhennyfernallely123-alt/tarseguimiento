<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TARSEGUIMIENTOGPS - Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga a nivel nacional">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TARSEGUIMIENTOGPS') - Trazabilidad y Monitoreo GPS</title>
    <link rel="icon" href="{{ asset('assets/icons/favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <x-navbar />

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- WhatsApp Float Button -->
    <a href="https://wa.link/n3jzrs" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Contactar por WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    @stack('scripts')
</body>
</html>
