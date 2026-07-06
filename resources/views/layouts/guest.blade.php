<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TARSEGUIMIENTOGPS - Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TARSEGUIMIENTOGPS')</title>
    <link rel="icon" href="{{ asset('assets/icons/favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <main>
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
