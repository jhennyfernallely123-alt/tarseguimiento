# Especificación de Diseño — Tarseguimiento

## Resumen

Proyecto Laravel 13 profesional con arquitectura MVC, panel administrativo Filament PHP,
y frontend público con Bootstrap 5 + Blade Components. Organizado para escalabilidad
y mantenibilidad empresarial.

## Stack Tecnológico

| Componente | Elección | Versión |
|---|---|---|
| Framework | Laravel | 13 |
| PHP | PHP | ^8.3 |
| CSS | Bootstrap | 5 |
| Admin Panel | Filament | ^3.x |
| Base de Datos | MySQL/MariaDB | - |
| Iconos | Bootstrap Icons | ^1.x |
| Assets | Vite | ^6.x |
| Autenticación | Filament | nativo |

## Estructura de Directorios

```
tarseguimiento/
├── app/
│   ├── Actions/                  # Clases de una sola responsabilidad
│   ├── Enums/                    # Enums tipados (UserRole, PostStatus)
│   ├── Helpers/                  # Funciones helper globales
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/            # Controladores admin extra-Filament
│   │   │   └── Frontend/         # Controladores públicos (PageController, ContactController)
│   ├── Interfaces/               # Contracts para Repositories/Services
│   ├── Providers/                # AppServiceProvider, FilamentServiceProvider
│   ├── Repositories/             # Abstracción de datos
│   ├── Services/                 # Lógica de negocio
│   └── Traits/                   # Traits reutilizables (Sluggable, ActiveScope, etc.)
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── docs/
│   └── superpowers/specs/
│       └── 2026-07-06-tarseguimiento-laravel-design.md
│
├── public/
│   └── assets/
│       ├── css/                  # CSS compilado o archivos estáticos
│       ├── js/                   # JS compilado o archivos estáticos
│       ├── images/               # Imágenes del sitio
│       ├── icons/                # Favicons, SVG icons
│       ├── fonts/                # Tipografías locales
│       └── videos/               # Videos del sitio
│
├── resources/
│   ├── css/
│   │   └── app.css               # Entry point Bootstrap 5 + custom
│   ├── js/
│   │   └── app.js                # Entry point Bootstrap JS + custom
│   └── views/
│       ├── admin/                # Vistas extra que complementan Filament
│       │   └── dashboard/        # Ej: dashboard personalizado
│       ├── components/           # Blade Components reutilizables
│       │   ├── button.blade.php
│       │   ├── card.blade.php
│       │   ├── footer.blade.php
│       │   ├── form-input.blade.php
│       │   ├── form-select.blade.php
│       │   ├── form-textarea.blade.php
│       │   ├── hero.blade.php
│       │   ├── modal.blade.php
│       │   └── navbar.blade.php
│       ├── layouts/
│       │   ├── app.blade.php     # Layout principal (navbar + footer)
│       │   └── guest.blade.php   # Layout mínimo (login, landing)
│       └── pages/                # Vistas públicas
│           ├── home.blade.php
│           ├── about.blade.php
│           ├── contact.blade.php
│           ├── privacy.blade.php
│           ├── services.blade.php
│           └── terms.blade.php
│
├── routes/
│   ├── admin.php                 # Filament + rutas admin adicionales
│   ├── api.php                   # API REST
│   ├── auth.php                  # Autenticación (delegada a Filament)
│   ├── channels.php              # Broadcasting (opcional)
│   └── web.php                   # Rutas públicas frontend
│
├── storage/
├── tests/
├── vite.config.js
├── composer.json
└── package.json
```

## Arquitectura de Frontend (Blade)

### Layouts

**layouts/app.blade.php**
- Estructura HTML completa
- Incluye: `<x-navbar/>`, `<main>{{ $slot }}</main>`, `<x-footer/>`
- Meta tags, CSRF, Vite @vite()
- Bootstrap CSS/JS, Bootstrap Icons

**layouts/guest.blade.php**
- Sin navbar ni footer
- Para landing pages, login, páginas mínimas
- Mismo `<head>` que app pero más limpio

### Componentes Blade

| Componente | Propósito | Props |
|---|---|---|
| `<x-navbar>` | Barra de navegación responsiva | `:active`, `brand`, `:links` |
| `<x-footer>` | Footer del sitio | `year`, `company` |
| `<x-hero>` | Sección hero (portada) | `title`, `subtitle`, `image`, `ctaText`, `ctaUrl` |
| `<x-button>` | Botones reutilizables | `variant`(primary/secondary/outline), `size`, `href`, `type` |
| `<x-card>` | Tarjetas de contenido | `title`, `image`, `body` |
| `<x-modal>` | Ventana modal | `id`, `title`, `size` |
| `<x-form-input>` | Input de formulario | `name`, `label`, `type`, `value`, `error` |
| `<x-form-textarea>` | Textarea | `name`, `label`, `value`, `error` |
| `<x-form-select>` | Select | `name`, `label`, `:options`, `value`, `error` |

### Vistas Públicas (resources/views/pages/)

Cada vista extiende `layouts.app` o `layouts.guest` según corresponda:
- **home.blade.php** → Landing page con hero, secciones, CTA
- **about.blade.php** → Quiénes somos
- **services.blade.php** → Servicios/tarjetas
- **contact.blade.php** → Formulario de contacto
- **privacy.blade.php** → Política de privacidad
- **terms.blade.php** → Términos y condiciones

## Arquitectura de Admin (Filament PHP)

### Panel Principal
- Panel configurado con Filament v3
- Path: `/admin`
- Middleware: `auth`, `verified`
- Brand name: "Tarseguimiento Admin"

### Recursos Filament (CRUDs)
- UserResource → Gestión de usuarios
- RoleResource → Roles y permisos (Spatie Permission)
- Recursos adicionales según necesidades del negocio

### Vistas Admin Extra
En `resources/views/admin/` — solo para lo que no cubra Filament:
- dashboard personalizado
- Reportes custom
- Landing page preview

## Rutas

**routes/web.php** — Frontend público
```php
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
```

**routes/admin.php** — Filament + admin extra
```php
// Filament se auto-registra
// Rutas admin adicionales aquí
```

**routes/auth.php** — Delegado a Filament

**routes/api.php** — API REST (futuro)

## Capa de Negocio Compartida

### Services (app/Services/)
- `ContactService.php` — Lógica de formulario de contacto
- `UserService.php` — Lógica de usuarios
- Servicios adicionales según necesidades

### Repositories (app/Repositories/)
- `UserRepository.php` — Abstracción de User::class
- `ContactRepository.php` — Abstracción de consultas de contacto
- Repositorios adicionales

### Interfaces (app/Interfaces/)
- `UserRepositoryInterface.php`
- `ContactRepositoryInterface.php`

### Actions (app/Actions/)
- Clases con una sola responsabilidad
- `SendContactNotification.php`
- `CreateUserAction.php`

### Enums (app/Enums/)
- `UserRole.php`
- `PostStatus.php`
- `ContactStatus.php`

### Helpers (app/Helpers/)
- Funciones helper globales (cargadas via composer autoload o service provider)
- `helpers.php` — Formateo de fechas, moneda, etc.

### Traits (app/Traits/)
- `HasSlug.php`
- `HasActiveScope.php`
- `HasTimestamps.php`

## Assets y Vite

### vite.config.js
```js
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    build: {
        outDir: 'public/assets',
    },
});
```

### resources/css/app.css
```css
@import 'bootstrap/dist/css/bootstrap.min.css';
@import 'bootstrap-icons/font/bootstrap-icons.css';
// Custom styles
```

### resources/js/app.js
```js
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
// Custom JS
```

## Principios de Diseño

1. **YAGNI** — Solo lo necesario para el MVP. Sin abstracciones prematuras.
2. **DRY** — Blade Components para todo elemento repetido.
3. **Responsive** — Bootstrap 5 grid + componentes responsivos.
4. **Escalabilidad** — Separación clara Frontend/Admin, carpetas por funcionalidad.
5. **Mantenibilidad** — Actions pequeñas, Services con responsabilidad única.
6. **Filament como acelerador** — Admin rápido sin sacrificar control.

## Próximos Pasos

1. Crear proyecto Laravel 13
2. Instalar y configurar Filament PHP
3. Configurar Bootstrap 5 + Vite
4. Crear estructura de directorios (app/, views/, assets/, routes/)
5. Implementar layouts (app, guest)
6. Implementar Blade Components
7. Implementar controladores Frontend + rutas web
8. Configurar capa de negocio (Services, Repositories, etc.)
9. Configurar Filament panel + recursos básicos
10. Verificar compilación de assets y navegación completa
