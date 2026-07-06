@props(['company' => 'TARSEGUIMIENTOGPS', 'year' => date('Y')])

<footer class="footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="text-white fw-bold mb-3">
                    <i class="bi bi-geo-alt-fill text-primary me-2"></i>TARSEGUIMIENTOGPS
                </h5>
                <p class="mb-3">
                    Trazabilidad, Análisis de Riesgos y Monitoreo de la Carga a nivel nacional.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="https://www.instagram.com/tarseguimientogps" target="_blank" rel="noopener" class="text-white fs-5" title="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://www.linkedin.com/in/jairo-rincon-gomez-32a15575/" target="_blank" rel="noopener" class="text-white fs-5" title="LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a href="https://wa.link/n3jzrs" target="_blank" rel="noopener" class="text-white fs-5" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Enlaces</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Inicio</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">Nosotros</a></li>
                    <li class="mb-2"><a href="{{ route('services') }}" class="text-white-50 text-decoration-none">Servicios</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-white-50 text-decoration-none">Contacto</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Contacto</h6>
                <ul class="list-unstyled">
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-telephone me-2"></i>
                        <a href="tel:3004360732" class="text-white-50 text-decoration-none">300 436 0732</a>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-envelope me-2"></i>
                        <a href="mailto:tarseguimientogps@gmail.com" class="text-white-50 text-decoration-none">tarseguimientogps@gmail.com</a>
                    </li>
                    <li class="mb-2 d-flex align-items-start">
                        <i class="bi bi-geo-alt me-2 mt-1"></i>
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
                <p class="mb-0 small text-white-50">© {{ $year }} {{ $company }}. Todos los derechos reservados.</p>
            </div>
        </div>
    </div>
</footer>
