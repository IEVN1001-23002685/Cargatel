<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Cargatel brinda servicios profesionales de fletes y mudanzas locales y foráneas, volado de muebles y renta de unidades con operador. Con más de 25 años de experiencia, garantizamos logística segura, puntual y confiable para tu traslado. ¡Cotiza hoy mismo!">
    <link rel="icon" type="image/x-icon" href="{{ asset('icons/icon/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('icons/icon/apple-icon-57x57.png') }}">
    <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('icons/icon/apple-icon-60x60.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('icons/icon/apple-icon-72x72.png') }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('icons/icon/apple-icon-76x76.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('icons/icon/apple-icon-114x114.png') }}">
    <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('icons/icon/apple-icon-120x120.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('icons/icon/apple-icon-144x144.png') }}">
    <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('icons/icon/apple-icon-152x152.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/icon/apple-icon-180x180.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon/android-icon-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/icon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('icons/icon/favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icons/icon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('icons/icon/manifest.json') }}">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ asset('icons/icon/ms-icon-144x144.png') }}">
    <meta name="theme-color" content="#ffffff">
    <title>Cargatel</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/menu.js'])
    @endif
</head>

<body>
    <header>
        <nav class="navbar" role="navigation" aria-label="Navegación principal">
            <a href="{{ route('home') }}" aria-label="Ir al inicio">
                <img src="{{ asset('icons/cargatel-logo-horizontal.svg') }}" alt="Cargatel Logo" width="350"
                    height="75" />
            </a>
            <button class="toggle" aria-label="Abrir menú de navegación">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                    class="bi bi-list" viewBox="0 0 16 16">
                    <path fill-rule="evenodd"
                        d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5" />
                </svg>
            </button>
            <ul class="navbar-links" aria-label="Menú de navegación">
                <li>
                    <a href="{{ route('home') }}" class="navbar-link"
                        title="Inicio de Cargatel, fletes y mudanzas">Inicio</a>
                </li>
                <li>
                    <a href="{{ route('cotizacion') }}" class="navbar-link"
                        title="Solicita tu cotización de flete o mudanza">Cotización</a>
                </li>
                <li>
                    <a href="{{ route('flota') }}" class="navbar-link"
                        title="Conoce nuestra flota de transporte">Flota</a>
                </li>
                <li>
                    <a href="{{ route('servicios') }}" class="navbar-link"
                        title="Servicios de mudanza y flete local o foráneo">Servicios</a>
                </li>
                <li>
                    <a href="{{ route('nosotros') }}" class="navbar-link"
                        title="Quiénes somos en Cargatel">Nosotros</a>
                </li>
            </ul>
            <button class="social-network-button" aria-label="Enviar mensaje por WhatsApp"
                onclick="window.open('https://api.whatsapp.com/send?phone=+524772170049&text=Hola,%20me%20gustar%C3%ADa%20saber%20m%C3%A1s%20sobre%20sus%20servicios%20de%20mudanzas%20y%20las%20opciones%20que%20ofrecen.%20Gracias%20%F0%9F%99%8F.', '_blank')">
                <span>WhatsApp</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                    class="bi bi-whatsapp" viewBox="0 0 16 16">
                    <path
                        d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                </svg>
            </button>
        </nav>
    </header>
    <main>
        {{ $slot }}
    </main>
    <footer>
        <footer role="contentinfo" class="footer">
            <div class="footer-columns">
                <nav aria-label="Enlaces útiles">
                    <h2 class="footer-title">Enlaces útiles</h2>
                    <ul>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Servicios</a>
                        </li>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Cobertura</a>
                        </li>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Comparativa</a>
                        </li>
                    </ul>
                </nav>
                <nav aria-label="Empresa">
                    <h2 class="footer-title">Empresa</h2>
                    <ul>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Nosotros</a>
                        </li>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Equipo</a>
                        </li>
                    </ul>
                </nav>
                <nav aria-label="Soporte">
                    <h2 class="footer-title">Soporte</h2>
                    <ul>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Contacto</a>
                        </li>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Recursos</a>
                        </li>
                        <li class="footer-list">
                            <a href="#" class="footer-content">Preguntas frecuentes</a>
                        </li>
                    </ul>
                </nav>
                <section aria-label="Información de contacto">
                    <h2 class="footer-title">Contáctanos</h2>
                    <address class="footer-contact">
                        <img src="{{ asset('icons/telephone.svg') }}" alt="" class="icon">
                        <a href="tel:+524772170049" aria-label="Llamar al +52 477 217 00 49"
                            class="footer-contact-link">
                            (477) 217-00-49
                        </a>
                    </address>
                    <br>
                    <address class="footer-contact">
                        <img src="{{ asset('icons/envelope.svg') }}" alt="" class="icon">
                        <a href="mailto:ventas@cargatel.com.mx" aria-label="Enviar correo a ventas@cargatel.com.mx"
                            class="footer-contact-link">ventas@cargatel.com.mx</a>
                    </address>
                    <h2 class="footer-title">Síguenos</h2>
                    <ul class="social-icons" aria-label="Redes sociales">
                        <li>
                            <a href="https://www.facebook.com/p/Cargatel-SA-de-CV-100063975362978/" target="_blank"
                                rel="noopener noreferrer" aria-label="Facebook de Cargatel">
                                <img src="{{ asset('icons/facebook.svg') }}" alt="" class="icon">
                            </a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/cargatel.mx" target="_blank" rel="noopener noreferrer"
                                aria-label="Instagram de Cargatel">
                                <img src="{{ asset('icons/instagram.svg') }}" alt="" class="icon">
                            </a>
                        </li>
                    </ul>
                </section>
            </div>
            <figcaption>
                <picture>
                    <source media="(min-width: 640px)" srcset="{{ asset('icons/cargatel-logo-horizontal.svg') }}">
                    <img src="{{ asset('icons/cargatel-logo-vertical.svg') }}" alt="Logo" width="100%"
                        height="100%" loading="lazy" decoding="async">
                </picture>
            </figcaption>
        </footer>
    </footer>

</html>
