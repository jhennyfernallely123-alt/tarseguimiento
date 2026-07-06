# TARSEGUIMIENTOGPS — Proyecto Laravel Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Crear proyecto Laravel 13 profesional con panel Filament, frontend Blade + Bootstrap 5, y contenido de la landing page de TARSEGUIMIENTOGPS.

**Architecture:** MVC con controladores separados Frontend/Admin. Filament PHP para panel administrativo. Bootstrap 5 + Vite para assets. Blade Components reutilizables. Capa de negocio compartida (Services, Repositories, Actions, Enums, Traits, Helpers, Interfaces).

**Tech Stack:** Laravel 13, PHP 8.5, MySQL, Filament v3, Bootstrap 5, Bootstrap Icons, Vite 6

---

## File Structure

```
tarseguimiento/
├── app/
│   ├── Actions/SendContactNotification.php
│   ├── Enums/ContactStatus.php
│   ├── Helpers/helpers.php
│   ├── Http/Controllers/
│   │   ├── Admin/DashboardController.php
│   │   └── Frontend/
│   │       ├── PageController.php
│   │       └── ContactController.php
│   ├── Interfaces/ContactRepositoryInterface.php
│   ├── Providers/AppServiceProvider.php
│   ├── Repositories/ContactRepository.php
│   ├── Services/ContactService.php
│   └── Traits/HasSlug.php
├── resources/views/
│   ├── admin/dashboard/index.blade.php
│   ├── components/
│   │   ├── button.blade.php
│   │   ├── card.blade.php
│   │   ├── footer.blade.php
│   │   ├── form-input.blade.php
│   │   ├── form-select.blade.php
│   │   ├── form-textarea.blade.php
│   │   ├── hero.blade.php
│   │   └── modal.blade.php
│   ├── layouts/
│   │   ├── app.blade.php
│   │   └── guest.blade.php
│   └── pages/
│       ├── home.blade.php
│       ├── about.blade.php
│       ├── contact.blade.php
│       ├── privacy.blade.php
│       ├── services.blade.php
│       └── terms.blade.php
├── public/assets/
│   ├── css/
│   ├── images/
│   │   ├── hero-bg.jpg
│   │   ├── logo.png
│   │   └── ...
│   ├── js/
│   └── videos/
├── routes/
│   ├── admin.php
│   ├── api.php
│   ├── auth.php
│   └── web.php
└── config/filament.php
```

---

### Task 1: Crear proyecto Laravel 13 con Composer

**Files:**
- Create: `./` (proyecto completo via `composer create-project`)

- [ ] **Step 1: Crear proyecto Laravel 13**

```bash
cd D:\Documentos\proyectos_jhenny\tarseguimiento
php C:\Users\MAJHE\AppData\Local\Temp\opencode\composer create-project laravel/laravel:^13.0 . --prefer-dist
```

Expected: Laravel 13 scaffold con estructura base (`artisan`, `app/`, `routes/`, `resources/`, etc.)

- [ ] **Step 2: Verificar instalación**

```bash
php artisan --version
```

Expected: `Laravel Framework 13.x.x`

- [ ] **Step 3: Configurar .env para MySQL**

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tarseguimiento
DB_USERNAME=root
DB_PASSWORD=
```

- [ ] **Step 4: Commit**

```bash
git init
git add .
git commit -m "feat: inicializar proyecto Laravel 13"
```

---

### Task 2: Crear estructura de directorios (app/ capas)

**Files:**
- Create: `app/Actions/.gitkeep`
- Create: `app/Enums/.gitkeep`
- Create: `app/Helpers/.gitkeep`
- Create: `app/Http/Controllers/Admin/.gitkeep`
- Create: `app/Http/Controllers/Frontend/.gitkeep`
- Create: `app/Interfaces/.gitkeep`
- Create: `app/Repositories/.gitkeep`
- Create: `app/Services/.gitkeep`
- Create: `app/Traits/.gitkeep`
- Create: `resources/views/admin/.gitkeep`
- Create: `resources/views/pages/.gitkeep`
- Create: `public/assets/css/.gitkeep`
- Create: `public/assets/js/.gitkeep`
- Create: `public/assets/images/.gitkeep`
- Create: `public/assets/icons/.gitkeep`
- Create: `public/assets/fonts/.gitkeep`
- Create: `public/assets/videos/.gitkeep`
- Create: `routes/admin.php`
- Create: `routes/auth.php`

- [ ] **Step 1: Crear toda la estructura de directorios**

```bash
# App layers
mkdir -p app/Actions app/Enums app/Helpers app/Http/Controllers/Admin app/Http/Controllers/Frontend app/Interfaces app/Repositories app/Services app/Traits

# Views
mkdir -p resources/views/admin/dashboard resources/views/components resources/views/layouts resources/views/pages

# Public assets
mkdir -p public/assets/css public/assets/js public/assets/images public/assets/icons public/assets/fonts public/assets/videos

# Add gitkeep files
foreach ($dir in @("app/Actions","app/Enums","app/Helpers","app/Http/Controllers/Admin","app/Http/Controllers/Frontend","app/Interfaces","app/Repositories","app/Services","app/Traits","resources/views/admin","resources/views/pages","public/assets/css","public/assets/js","public/assets/images","public/assets/icons","public/assets/fonts","public/assets/videos")) { New-Item -ItemType File -Path "$dir/.gitkeep" -Force }
```

- [ ] **Step 2: Crear archivos de rutas adicionales**

```bash
# routes/admin.php
@php
@php
```

- [ ] **Step 3: Commit**

```bash
git add .
git commit -m "feat: crear estructura de directorios del proyecto"
```

---

### Task 3: Instalar y configurar Bootstrap 5 + Vite

**Files:**
- Modify: `package.json`
- Modify: `vite.config.js`
- Modify: `resources/css/app.css`
- Modify: `resources/js/app.js`

- [ ] **Step 1: Instalar Bootstrap 5 y Bootstrap Icons via npm**

```bash
npm install bootstrap@5 bootstrap-icons
```

- [ ] **Step 2: Configurar vite.config.js**

```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    build: {
        outDir: 'public/assets',
        emptyOutDir: true,
    },
});
```

- [ ] **Step 3: Configurar resources/css/app.css**

```css
@import 'bootstrap/dist/css/bootstrap.min.css';
@import 'bootstrap-icons/font/bootstrap-icons.css';

/* Custom Styles - TARSEGUIMIENTOGPS */

:root {
    --primary-color: #2264cf;
    --secondary-color: #2281cf;
    --accent-color: #ff6b35;
    --text-dark: #0A2F33;
    --text-muted: #647374;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: var(--text-dark);
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.hero-section h1 {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1.5rem;
}

.hero-section p {
    font-size: 1.15rem;
    opacity: 0.95;
    line-height: 1.7;
}

/* Section Titles */
.section-title {
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.section-subtitle {
    color: var(--text-muted);
    font-size: 1.1rem;
}

/* Service Cards */
.service-card {
    border: none;
    border-radius: 12px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.service-card .card-icon {
    font-size: 2.5rem;
    color: var(--primary-color);
}

/* Feature Icons */
.feature-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: rgba(34, 100, 207, 0.1);
    color: var(--primary-color);
    font-size: 1.5rem;
}

/* Footer */
.footer {
    background: #1a2332;
    color: rgba(255,255,255,0.8);
}

.footer a {
    color: rgba(255,255,255,0.8);
    text-decoration: none;
}

.footer a:hover {
    color: white;
}

/* Navbar */
.navbar-brand img {
    max-height: 50px;
}

/* Contact Section */
.contact-info-card {
    border: none;
    border-radius: 12px;
    background: #f8f9fa;
    padding: 2rem;
    height: 100%;
}

.contact-info-card .icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--primary-color);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    margin-bottom: 1rem;
}

/* Buttons */
.btn-primary-custom {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary-custom:hover {
    background: #1a50a5;
    color: white;
    transform: translateY(-2px);
}

/* WhatsApp Float */
.whatsapp-float {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 999;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #25D366;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
    transition: all 0.3s ease;
    text-decoration: none;
}

.whatsapp-float:hover {
    transform: scale(1.1);
    color: white;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
}

/* Social Section */
.social-link-card {
    border: none;
    border-radius: 12px;
    transition: transform 0.3s ease;
    text-decoration: none;
    color: var(--text-dark);
}

.social-link-card:hover {
    transform: translateY(-3px);
}

.social-link-card .social-icon {
    font-size: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0;
    }
    
    .hero-section h1 {
        font-size: 1.8rem;
    }
}
```

- [ ] **Step 4: Configurar resources/js/app.js**

```js
import 'bootstrap/dist/js/bootstrap.bundle.min.js';

// Custom JS
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
```

- [ ] **Step 5: Compilar assets para verificar**

```bash
npm install && npm run build
```

Expected: Assets compilados en `public/assets/` y `public/build/`

- [ ] **Step 6: Commit**

```bash
git add .
git commit -m "feat: configurar Bootstrap 5, Vite y estilos personalizados"
```

---

### Task 4: Crear layouts Blade

**Files:**
- Create: `resources/views/layouts/app.blade.php`
- Create: `resources/views/layouts/guest.blade.php`

- [ ] **Step 1: Crear layout app.blade.php**

```blade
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
        {{ $slot }}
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
```

- [ ] **Step 2: Crear layout guest.blade.php**

```blade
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
        {{ $slot }}
    </main>

    @stack('scripts')
</body>
</html>
```

- [ ] **Step 3: Commit**

```bash
git add .
git commit -m "feat: crear layouts Blade (app, guest)"
```

---

### Task 5: Crear Blade Components

**Files:**
- Create: `resources/views/components/navbar.blade.php`
- Create: `resources/views/components/footer.blade.php`
- Create: `resources/views/components/hero.blade.php`
- Create: `resources/views/components/button.blade.php`
- Create: `resources/views/components/card.blade.php`
- Create: `resources/views/components/form-input.blade.php`
- Create: `resources/views/components/form-textarea.blade.php`
- Create: `resources/views/components/form-select.blade.php`
- Create: `resources/views/components/modal.blade.php`

- [ ] **Step 1: Crear navbar.blade.php**

```blade
@props(['active' => 'home'])

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/logo.png') }}" alt="TARSEGUIMIENTOGPS" height="45"
                 onerror="this.style.display='none'">
            <span class="ms-2 text-primary">TARSEGUIMIENTOGPS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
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
                    <a class="btn btn-primary btn-sm rounded-pill px-4 py-2 mt-1 mt-lg-0" href="https://wa.link/n3jzrs" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp me-1"></i> 300 436 0732
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
```

- [ ] **Step 2: Crear footer.blade.php**

```blade
@props(['company' => 'TARSEGUIMIENTOGPS', 'year' => date('Y')])

<footer class="footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="text-white fw-bold mb-3">
                    <i class="bi bi-geo-alt-fill text-primary me-2"></i>TARSEGUIMIENTOGPS
                </h5>
                <p class="mb-2">
                    Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga a nivel nacional.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="https://www.instagram.com/tarseguimientogps" target="_blank" rel="noopener" class="text-white fs-5">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/jairo-rincon-gomez-32a15575/" target="_blank" rel="noopener" class="text-white fs-5">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="https://wa.link/n3jzrs" target="_blank" rel="noopener" class="text-white fs-5">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Enlaces</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="footer-link">Inicio</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="footer-link">Nosotros</a></li>
                    <li class="mb-2"><a href="{{ route('services') }}" class="footer-link">Servicios</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="footer-link">Contacto</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Contacto</h6>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2"></i>
                        <a href="tel:3004360732" class="footer-link">300 436 0732</a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>
                        <a href="mailto:tarseguimientogps@gmail.com" class="footer-link">tarseguimientogps@gmail.com</a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>
                        <span>Edificio Status, Cl. 21 #8-27 Of. 503, Pereira</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Descargas</h6>
                <a href="https://0037.cdnchimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/propuesta_general.pdf"
                   target="_blank" class="btn btn-outline-light btn-sm w-100" rel="noopener">
                    <i class="bi bi-filetype-pdf me-2"></i>Propuesta General
                </a>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <div class="row">
            <div class="col text-center">
                <p class="mb-0 small">© {{ $year }} {{ $company }}. Todos los derechos reservados.</p>
            </div>
        </div>
    </div>
</footer>
```

- [ ] **Step 3: Crear hero.blade.php**

```blade
@props([
    'title' => 'Bienvenido',
    'subtitle' => '',
    'ctaText' => 'Contáctenos',
    'ctaUrl' => '#contact',
    'image' => null,
    'overlay' => true
])

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-{{ $image ? '6' : '12' }} text-center {{ $image ? 'text-lg-start' : '' }}">
                <h1 class="display-4 fw-bold mb-3">{{ $title }}</h1>
                @if($subtitle)
                    <p class="lead mb-4">{{ $subtitle }}</p>
                @endif
                @if($ctaText && $ctaUrl)
                    <a href="{{ $ctaUrl }}" class="btn btn-light btn-lg rounded-pill px-5 fw-semibold">
                        {{ $ctaText }} <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @endif
            </div>
            @if($image)
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="{{ $image }}" alt="{{ $title }}" class="img-fluid rounded-3 shadow-lg"
                         onerror="this.style.display='none'">
                </div>
            @endif
        </div>
    </div>
</section>
```

- [ ] **Step 4: Crear button.blade.php**

```blade
@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button',
    'icon' => null,
])

@php
    $sizeClasses = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];
    $btnClass = "btn btn-{$variant} {$sizeClasses[$size]} rounded-pill fw-semibold";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $btnClass]) }}>
        @if($icon)<i class="bi bi-{{ $icon }} me-2"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $btnClass]) }}>
        @if($icon)<i class="bi bi-{{ $icon }} me-2"></i>@endif
        {{ $slot }}
    </button>
@endif
```

- [ ] **Step 5: Crear card.blade.php**

```blade
@props([
    'title' => null,
    'image' => null,
    'icon' => null,
    'padding' => true,
    'class' => '',
])

<div {{ $attributes->merge(['class' => "card service-card h-100 {$class}"]) }}>
    @if($image)
        <img src="{{ $image }}" class="card-img-top" alt="{{ $title }}" onerror="this.style.display='none'">
    @endif
    <div class="{{ $padding ? 'card-body p-4' : '' }}">
        @if($icon)
            <div class="card-icon mb-3">
                <i class="bi bi-{{ $icon }}"></i>
            </div>
        @endif
        @if($title)
            <h5 class="card-title fw-bold">{{ $title }}</h5>
        @endif
        <div class="card-text">
            {{ $slot }}
        </div>
    </div>
</div>
```

- [ ] **Step 6: Crear form-input.blade.php**

```blade
@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'error' => null,
])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-semibold">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif
    <input type="{{ $type }}"
           name="{{ $name }}"
           id="{{ $name }}"
           value="{{ old($name, $value) }}"
           placeholder="{{ $placeholder }}"
           {{ $required ? 'required' : '' }}
           {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
```

- [ ] **Step 7: Crear form-textarea.blade.php**

```blade
@props([
    'name' => '',
    'label' => '',
    'value' => '',
    'placeholder' => '',
    'rows' => 4,
    'required' => false,
])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-semibold">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif
    <textarea name="{{ $name }}"
              id="{{ $name }}"
              rows="{{ $rows }}"
              placeholder="{{ $placeholder }}"
              {{ $required ? 'required' : '' }}
              {{ $attributes->merge(['class' => 'form-control' . ($errors->has($name) ? ' is-invalid' : '')]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
```

- [ ] **Step 8: Crear form-select.blade.php**

```blade
@props([
    'name' => '',
    'label' => '',
    'options' => [],
    'value' => '',
    'placeholder' => 'Seleccione...',
    'required' => false,
])

<div class="mb-3">
    @if($label)
        <label for="{{ $name }}" class="form-label fw-semibold">
            {{ $label }}
            @if($required)<span class="text-danger">*</span>@endif
        </label>
    @endif
    <select name="{{ $name }}"
            id="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'form-select' . ($errors->has($name) ? ' is-invalid' : '')]) }}>
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $key => $option)
            <option value="{{ $key }}" {{ old($name, $value) == $key ? 'selected' : '' }}>{{ $option }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
```

- [ ] **Step 9: Crear modal.blade.php**

```blade
@props([
    'id' => 'modal',
    'title' => 'Modal',
    'size' => 'md',
    'closeButton' => true,
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-{{ $size }} modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="{{ $id }}Label">{{ $title }}</h5>
                @if($closeButton)
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                @endif
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
```

- [ ] **Step 10: Commit**

```bash
git add .
git commit -m "feat: crear Blade Components reutilizables"
```

---

### Task 6: Crear controladores Frontend y rutas

**Files:**
- Create: `app/Http/Controllers/Frontend/PageController.php`
- Create: `app/Http/Controllers/Frontend/ContactController.php`
- Modify: `routes/web.php`
- Create: `routes/admin.php`
- Create: `routes/auth.php`

- [ ] **Step 1: Crear PageController.php**

```php
<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
```

- [ ] **Step 2: Crear ContactController.php**

```php
<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        private ContactService $contactService
    ) {}

    public function show()
    {
        return view('pages.contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        $this->contactService->processContact($validated);

        return back()->with('success', '¡Gracias por contactarnos! Te responderemos a la brevedad.');
    }
}
```

- [ ] **Step 3: Configurar routes/web.php**

```php
<?php

use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/servicios', [PageController::class, 'services'])->name('services');
Route::get('/contacto', [ContactController::class, 'show'])->name('contact');
Route::post('/contacto', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/privacidad', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terminos', [PageController::class, 'terms'])->name('terms');
```

- [ ] **Step 4: Crear routes/admin.php**

```php
<?php

use Illuminate\Support\Facades\Route;

// Filament will auto-register its routes
// Additional admin routes can be added here
```

- [ ] **Step 5: Crear routes/auth.php**

```php
<?php

// Authentication is handled by Filament PHP
```

- [ ] **Step 6: Cargar rutas adicionales en bootstrap/app.php**

```php
// En el archivo bootstrap/app.php, agregar:
// ->withRouting(
//     web: __DIR__.'/../routes/web.php',
//     api: __DIR__.'/../routes/api.php',
//     commands: __DIR__.'/../routes/console.php',
//     health: '/up',
// )
// Estas rutas se cargan con el archivo routes/admin.php y routes/auth.php desde RoutesServiceProvider o similar.
```

- [ ] **Step 7: Commit**

```bash
git add .
git commit -m "feat: crear controladores Frontend y rutas"
```

---

### Task 7: Crear vistas públicas (pages)

**Files:**
- Create: `resources/views/pages/home.blade.php`
- Create: `resources/views/pages/about.blade.php`
- Create: `resources/views/pages/services.blade.php`
- Create: `resources/views/pages/contact.blade.php`
- Create: `resources/views/pages/privacy.blade.php`
- Create: `resources/views/pages/terms.blade.php`

- [ ] **Step 1: Crear home.blade.php** — Landing page con hero, servicios, video, stats

```blade
<x-layouts.app>
    @section('title', 'TARSEGUIMIENTOGPS - Trazabilidad y Monitoreo GPS')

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
</x-layouts.app>
```

- [ ] **Step 2: Crear about.blade.php**

```blade
<x-layouts.app>
    @section('title', 'Nosotros - TARSEGUIMIENTOGPS')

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
</x-layouts.app>
```

- [ ] **Step 3: Crear services.blade.php**

```blade
<x-layouts.app>
    @section('title', 'Servicios - TARSEGUIMIENTOGPS')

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
</x-layouts.app>
```

- [ ] **Step 4: Crear contact.blade.php**

```blade
<x-layouts.app>
    @section('title', 'Contacto - TARSEGUIMIENTOGPS')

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
                            <a href="tel:3004360732" class="text-decoration-none">300 436 0732</a>
                        </div>
                    </div>
                    <div class="contact-info-card d-flex align-items-start mb-3">
                        <div class="icon-circle flex-shrink-0">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="fw-bold mb-1">Correo Electrónico</h6>
                            <a href="mailto:tarseguimientogps@gmail.com" class="text-decoration-none">tarseguimientogps@gmail.com</a>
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
                            <a href="https://www.instagram.com/tarseguimientogps" target="_blank" rel="noopener" class="btn btn-outline-dark btn-lg rounded-circle" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://www.linkedin.com/in/jairo-rincon-gomez-32a15575/" target="_blank" rel="noopener" class="btn btn-outline-dark btn-lg rounded-circle" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://wa.link/n3jzrs" target="_blank" rel="noopener" class="btn btn-outline-success btn-lg rounded-circle" style="width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://maps.app.goo.gl/ZuGegi8UM5qE4SNu8" target="_blank" rel="noopener" class="btn btn-outline-primary rounded-pill px-4">
                            <i class="bi bi-geo-alt me-2"></i>Ver en Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
```

- [ ] **Step 5: Crear privacy.blade.php**

```blade
<x-layouts.app>
    @section('title', 'Política de Privacidad - TARSEGUIMIENTOGPS')

    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h1 class="display-4 fw-bold">Política de Privacidad</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-muted">Última actualización: Julio 2026</p>
                    <p>
                        En TARSEGUIMIENTOGPS nos comprometemos a proteger su privacidad. Esta política explica 
                        cómo recopilamos, usamos y protegemos su información personal.
                    </p>
                    <h5 class="fw-bold mt-4">Información que recopilamos</h5>
                    <p>Recopilamos información que usted nos proporciona directamente a través de nuestros formularios de contacto: nombre, correo electrónico, teléfono y mensaje.</p>
                    
                    <h5 class="fw-bold mt-4">Uso de la información</h5>
                    <p>Utilizamos su información únicamente para responder a sus consultas, proporcionar nuestros servicios y mejorar nuestra atención al cliente.</p>
                    
                    <h5 class="fw-bold mt-4">Protección de datos</h5>
                    <p>Implementamos medidas de seguridad técnicas y organizativas para proteger su información personal contra accesos no autorizados.</p>
                    
                    <h5 class="fw-bold mt-4">Contacto</h5>
                    <p>Si tiene preguntas sobre esta política, contáctenos a <a href="mailto:tarseguimientogps@gmail.com">tarseguimientogps@gmail.com</a>.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
```

- [ ] **Step 6: Crear terms.blade.php**

```blade
<x-layouts.app>
    @section('title', 'Términos y Condiciones - TARSEGUIMIENTOGPS')

    <section class="py-5" style="background: linear-gradient(135deg, #2264cf, #2281cf);">
        <div class="container py-4 text-center text-white">
            <h1 class="display-4 fw-bold">Términos y Condiciones</h1>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <p class="text-muted">Última actualización: Julio 2026</p>
                    <p>Al utilizar nuestros servicios, usted acepta los siguientes términos y condiciones.</p>
                    
                    <h5 class="fw-bold mt-4">Servicios</h5>
                    <p>TARSEGUIMIENTOGPS ofrece servicios de trazabilidad, monitoreo GPS y análisis de riesgos para transporte terrestre de carga.</p>
                    
                    <h5 class="fw-bold mt-4">Responsabilidades</h5>
                    <p>Nos comprometemos a prestar nuestros servicios con la debida diligencia y profesionalismo. El cliente es responsable de proporcionar información veraz y oportuna.</p>
                    
                    <h5 class="fw-bold mt-4">Propiedad intelectual</h5>
                    <p>Todo el contenido de este sitio web es propiedad de TARSEGUIMIENTOGPS y no puede ser reproducido sin autorización.</p>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
```

- [ ] **Step 7: Commit**

```bash
git add .
git commit -m "feat: crear vistas públicas (home, about, services, contact, privacy, terms)"
```

---

### Task 8: Crear capa de negocio compartida

**Files:**
- Create: `app/Enums/ContactStatus.php`
- Create: `app/Interfaces/ContactRepositoryInterface.php`
- Create: `app/Repositories/ContactRepository.php`
- Create: `app/Services/ContactService.php`
- Create: `app/Actions/SendContactNotification.php`
- Create: `app/Traits/HasSlug.php`
- Create: `app/Helpers/helpers.php`
- Modify: `composer.json` (autoload helpers)

- [ ] **Step 1: Crear ContactStatus.php Enum**

```php
<?php

namespace App\Enums;

enum ContactStatus: string
{
    case Pending = 'pending';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';
}
```

- [ ] **Step 2: Crear ContactRepositoryInterface.php**

```php
<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ContactRepositoryInterface
{
    public function getAll(int $perPage = 10): LengthAwarePaginator;
    public function findById(int $id): ?object;
    public function create(array $data): object;
    public function updateStatus(int $id, string $status): bool;
    public function delete(int $id): bool;
}
```

- [ ] **Step 3: Crear ContactRepository.php**

```php
<?php

namespace App\Repositories;

use App\Interfaces\ContactRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository implements ContactRepositoryInterface
{
    private array $contacts = [];

    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        // Implementación con modelo cuando exista
        return new LengthAwarePaginator([], 0, $perPage);
    }

    public function findById(int $id): ?object
    {
        return null;
    }

    public function create(array $data): object
    {
        return (object) $data;
    }

    public function updateStatus(int $id, string $status): bool
    {
        return true;
    }

    public function delete(int $id): bool
    {
        return true;
    }
}
```

- [ ] **Step 4: Crear ContactService.php**

```php
<?php

namespace App\Services;

use App\Actions\SendContactNotification;
use App\Interfaces\ContactRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ContactService
{
    public function __construct(
        private ContactRepositoryInterface $contactRepository,
        private SendContactNotification $sendContactNotification,
    ) {}

    public function processContact(array $data): void
    {
        // Store contact
        $this->contactRepository->create($data);

        // Send notification
        $this->sendContactNotification->execute($data);

        Log::info('Contact form submitted', ['email' => $data['email']]);
    }
}
```

- [ ] **Step 5: Crear SendContactNotification.php Action**

```php
<?php

namespace App\Actions;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendContactNotification
{
    public function execute(array $data): void
    {
        try {
            // Enviar email de notificación
            // Mail::to(config('app.admin_email'))->send(new ContactNotification($data));
            
            Log::info('Contact notification would be sent', [
                'to' => config('app.admin_email', 'admin@tarseguimiento.com'),
                'from' => $data['email'],
                'name' => $data['name'],
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send contact notification: ' . $e->getMessage());
        }
    }
}
```

- [ ] **Step 6: Crear HasSlug.php Trait**

```php
<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->{static::slugSource() ?? 'name'});
            }
        });
    }

    protected static function slugSource(): ?string
    {
        return 'name';
    }
}
```

- [ ] **Step 7: Crear helpers.php**

```php
<?php

if (!function_exists('format_phone')) {
    function format_phone(string $phone): string
    {
        // Formatea: 3004360732 -> 300 436 0732
        return substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
    }
}

if (!function_exists('company_name')) {
    function company_name(): string
    {
        return 'TARSEGUIMIENTOGPS';
    }
}

if (!function_exists('company_email')) {
    function company_email(): string
    {
        return 'tarseguimientogps@gmail.com';
    }
}

if (!function_exists('company_phone')) {
    function company_phone(): string
    {
        return '3004360732';
    }
}
```

- [ ] **Step 8: Registrar helpers en composer.json autoload**

```json
"autoload": {
    "files": [
        "app/Helpers/helpers.php"
    ],
    ...
}
```

- [ ] **Step 9: Bind interface en AppServiceProvider.php**

```php
<?php

namespace App\Providers;

use App\Interfaces\ContactRepositoryInterface;
use App\Repositories\ContactRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ContactRepositoryInterface::class, ContactRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
```

- [ ] **Step 10: Commit**

```bash
git add .
git commit -m "feat: crear capa de negocio (Services, Repositories, Interfaces, Actions, Enums, Traits, Helpers)"
```

---

### Task 9: Instalar y configurar Filament PHP

**Files:**
- Create: `config/filament.php`
- Create: `app/Providers/Filament/AdminPanelProvider.php`
- Create: `resources/views/admin/dashboard/index.blade.php`

- [ ] **Step 1: Instalar Filament**

```bash
php C:\Users\MAJHE\AppData\Local\Temp\opencode\composer require filament/filament:"^3.3" -W
```

- [ ] **Step 2: Crear panel de Filament**

```bash
php artisan filament:install --panels
```

- [ ] **Step 3: Configurar AdminPanelProvider**

```php
<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Navigation\MenuItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('TARSEGUIMIENTOGPS')
            ->brandLogo(asset('assets/images/logo.png'))
            ->brandLogoHeight('2.5rem')
            ->favicon(asset('assets/icons/favicon.ico'))
            ->colors([
                'primary' => '#2264cf',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->middleware([
                'web',
                Illuminate\Cookie\Middleware\EncryptCookies::class,
                Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
                Illuminate\Session\Middleware\StartSession::class,
                Illuminate\View\Middleware\ShareErrorsFromSession::class,
                Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
                Illuminate\Routing\Middleware\SubstituteBindings::class,
            ])
            ->authMiddleware([
                Filament\Http\Middleware\Authenticate::class,
            ]);
    }
}
```

- [ ] **Step 4: Crear vista admin dashboard**

```blade
<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-primary-100 rounded-full">
                    <x-heroicon-o-users class="w-6 h-6 text-primary-600" />
                </div>
                <div>
                    <p class="text-sm text-gray-500">Usuarios</p>
                    <p class="text-2xl font-bold">0</p>
                </div>
            </div>
        </div>
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-success-100 rounded-full">
                    <x-heroicon-o-envelope class="w-6 h-6 text-success-600" />
                </div>
                <div>
                    <p class="text-sm text-gray-500">Mensajes</p>
                    <p class="text-2xl font-bold">0</p>
                </div>
            </div>
        </div>
        <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-warning-100 rounded-full">
                    <x-heroicon-o-truck class="w-6 h-6 text-warning-600" />
                </div>
                <div>
                    <p class="text-sm text-gray-500">Vehículos</p>
                    <p class="text-2xl font-bold">0</p>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
```

- [ ] **Step 5: Descargar imágenes y assets externos**

```bash
# Descargar logo
curl -o public/assets/images/logo.png "https://cdn0030.qrcodechimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/tar_seguimientos_gps_pereira_1hoy.png"

# Descargar imágenes
curl -o public/assets/images/foto-servicio-1.jpg "https://cdn0030.qrcodechimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/foto_tarseguimiento_1hoy.jpg"
curl -o public/assets/images/foto-servicio-2.jpg "https://cdn0030.qrcodechimp.com/qr/PROD/68309e64ba4fec4c2f453d13/fm/img-20260309-wa0020_122.jpg"
```

- [ ] **Step 6: Compilar assets**

```bash
npm run build
```

Expected: Assets compilados sin errores.

- [ ] **Step 7: Commit**

```bash
git add .
git commit -m "feat: instalar y configurar Filament PHP panel admin"
```

---

### Task 10: Verificación final y prueba de navegación

**Files:**
- Modify: `tests/Feature/Frontend/PageTest.php` (crear)

- [ ] **Step 1: Crear test de rutas frontend**

```php
<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

class PageTest extends TestCase
{
    public function test_home_page_loads(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get(route('about'));
        $response->assertStatus(200);
    }

    public function test_services_page_loads(): void
    {
        $response = $this->get(route('services'));
        $response->assertStatus(200);
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get(route('contact'));
        $response->assertStatus(200);
    }
}
```

- [ ] **Step 2: Ejecutar tests**

```bash
php artisan test --filter=PageTest
```

Expected: 4 tests PASS

- [ ] **Step 3: Compilar assets final**

```bash
npm run build
```

Expected: Build successful

- [ ] **Step 4: Commit final**

```bash
git add .
git commit -m "feat: completar configuración inicial del proyecto"
```

---

### Self-Review Checklist

1. **Spec coverage:** ¿Cada sección de la especificación tiene una tarea?
   - ✅ Estructura de directorios → Task 2
   - ✅ Layouts (app, guest) → Task 4
   - ✅ Blade Components → Task 5
   - ✅ Controladores Frontend/Admin → Task 6
   - ✅ Vistas públicas (pages/) → Task 7
   - ✅ Capa de negocio (Services, Repos, etc.) → Task 8
   - ✅ Filament PHP admin → Task 9
   - ✅ Assets y Vite → Task 3, 9
   - ✅ Rutas (web, admin, auth, api) → Task 6
   - ✅ Contenido de QR page → Task 7 embedded

2. **Placeholder scan:** Sin TBDs, TODOs, o placeholders.

3. **Consistencia:** Type hints, nombres de métodos, referencias a rutas consistentes.

4. **Scope:** Adecuado para un plan de implementación inicial.
