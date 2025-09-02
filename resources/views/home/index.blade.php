<x-layout>
    @vite(['resources/css/app.css', 'resources/css/pages/home.css', 'resources/js/inicio.js'])

    <section id="first-section" role="region" aria-label="Inicio">
        <picture>
            <source media="(min-width: 640px)" srcset="{{ asset('image/inicio/img-20250614-02.webp') }}" type="image/webp">
            <source media="(max-width: 768px)" srcset="{{ asset('image/inicio/img-20250614-04-m.webp') }}"
                type="image/webp">
            <img src="{{ asset('image/inicio/img-20250614-02.webp') }}" alt="Descripción clara y concisa de la imagen"
                loading="lazy" decoding="async" class="main-image">
        </picture>
        <h1 class="main-title">Tu servicio de logística y mudanzas en toda la república</h1>
        <p class="main-subtitle">
            Más de 25 años de experiencia nos respaldan como especialistas en locales y foráneas, fletes
            económicos, volado de muebles y renta de operados en toda la República Mexicana.
        </p>
    </section>
    <section id="second-section" role="region" aria-label="Sobre nosotros">
        <h2 class="primary-title">Comprometidos con tu logística</h2>
        <p class="second-text">
            Con nuestro cotizador en línea, completa nuestro formulario y uno de nuestros asesores se comunicará
            contigo para atender tu solicitud
        </p>
        <button class="main-button" id="btnCotizar" aria-label="Cotizar" data-url="{{ route('cotizacion') }}">
            Saber más
        </button>
    </section>
    <section id="third-section" role="region" aria-label="Nuestra flota">
        <div class="care-section" aria-hidden="true"
            style="background-image: url('{{ asset('image/inicio/img-20250614-05.jpg') }}'); 
            background-size: cover; 
            background-position: center;">
            <div class="care-overlay">
                <article class="care-content">
                    <h3 class="care-subtitle">Tecnología y mantenimiento</h3>
                    <h2 class="care-title">Una flota moderna y confiable</h2>
                    <button class="secondary-button" id="btnFlota" aria-label="Conocer más sobre nuestra flota"
                        data-url="{{ route('flota') }}">
                        Ver más
                    </button>
                    <p class="care-description">
                        Contamos con unidades nuevas y en constante mantenimiento para
                        garantizar seguridad en cada envío.
                    </p>
                    <ul class="care-options-list">
                        <li>GPS en tiempo real</li>
                        <li>Control de temperatura</li>
                        <li>Conductores certificados</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>
    <section id="fourth-section" role="region" aria-label="Nuestros servicios">
        <h2 class="primary-title">Servicios que se adaptan a ti</h2>
        <div class="services">
            <article class="service-card">
                <img src="{{ asset('image/inicio/img-20250614-11.webp') }}" alt="Camión de entrega exprés"
                    loading="lazy" class=" service-card-img">
                <h3 class="title-services-card">Logística Exprés Personalizada</h3>
                <p class="service-card-text">
                    Ofrecemos soluciones de entrega exprés adaptadas a tus tiempos y necesidades. Desde pequeños
                    paquetes hasta cargas medianas, nuestro servicio se distingue por su eficiencia, monitoreo en
                    tiempo real y atención dedicada para asegurar que tu mercancía llegue justo cuando la necesitas.
                </p>
                <button class="main-button" aria-label="Conocer más sobre envío exprés"
                    data-url="{{ route('servicios') }}#envioExpress">
                    Ver servicio
                </button>
            </article>
            <article class="service-card">
                <img src="{{ asset('image/inicio/img-20250614-09.webp') }}"
                    alt="Caja refrigerada para transporte de alimentos" loading="lazy" class=" service-card-img">
                <h3 class="title-services-card">Entrega de Última Milla</h3>
                <p class="service-card-text">
                    Nos encargamos del tramo final en la cadena logística con entregas rápidas, precisas y seguras.
                    Ideal para e-commerce, tiendas y distribución urbana. Optimizamos rutas y tiempos para
                    garantizar que tu producto llegue en perfecto estado, justo a tiempo y en manos del destinatario
                    correcto.
                </p>
                <button class="main-button" aria-label="Conocer más sobre transporte refrigerado"
                    data-url="{{ route('servicios') }}#ultimaMilla">
                    Ver servicio
                </button>
            </article>
            <article class="service-card">
                <img src="{{ asset('image/inicio/img-20250614-07.webp') }}" alt="Equipo cargando maquinaria pesada"
                    loading="lazy" class="service-card-img">
                <h3 class="title-services-card">Carga especializada</h3>
                <p class="service-card-text">
                    Nos especializamos en el traslado seguro de maquinaria pesada, estructuras de gran volumen y
                    equipos industriales. Contamos con operadores capacitados y tecnología de carga avanzada para
                    asegurar maniobras eficientes, sin comprometer la integridad de tus activos.
                </p>
                <button class="main-button" aria-label="Conocer más sobre carga especializada"
                    data-url="{{ route('servicios') }}#cargaEspecializada">
                    Ver servicio
                </button>   
            </article>
        </div>
    </section>
    <section id="fifth-section" role="region" aria-label="Contáctanos">
        <h2 class="primary-title">¿Tienes dudas? Hablemos</h2>
        <div class="contact-cards">
            <div class="contact-card">
                <h3 class="contact-card-title">Atención personalizada</h3>
                <p class="contact-card-description">
                    Tu solicitud, nuestra prioridad Queremos brindarte la mejor atención, por eso ponemos a tu
                    disposición dos opciones para contactarnos según tus necesidades.
                </p>
                <p class="contact-card-description">
                    Si deseas una cotización personalizada, completa el formulario detallado con tu nombre,
                    teléfono, dirección de origen y destino, así como el tipo de objetos que deseas trasladar.
                    Nuestro equipo evaluará tu solicitud y te dará una respuesta puntual.
                </p>
                <p class="contact-card-description">
                    ¿Tienes dudas, comentarios o simplemente quieres ponerte en contacto con nosotros? Utiliza el
                    formulario general y con gusto te atenderemos lo antes posible.
                </p>
            </div>
            <div class="contact-card-image">
                <img src="{{ asset('image/inicio/img-20250614-06.webp') }}"
                    alt="Asesor atendiendo consulta vía telefónica" width="720" height="400" class="card-image">
            </div>
        </div>
    </section>
    <section id="sixth-section" role="region" aria-label="Ubicaciones de nuestras oficinas">
        <div class="location-card">
            <h2 class="card-title">Tres ubicaciones, un mismo compromiso</h2>
            <p class="card-subtitle">
                En cada una de nuestras sucursales encontrarás el mismo nivel de atención, profesionalismo y
                dedicación. Estamos listos para recibirte, resolver tus dudas y ofrecerte el servicio que mereces.
                Visítanos en la ubicación que más te convenga, ¡estamos aquí para atenderte!
            </p>
        </div>
        <div class="map-cards">
            <article class="map-card">
                <h3 class="map-card-title">León</h3>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3721.0528668112065!2d-101.68718412402801!3d21.150294283591776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85c718ad4b8fd317%3A0x5748ca9c1ad0448!2sCargatel%20S.A.%20de%20C.V.!5e0!3m2!1sen!2smx!4v1754073443940!5m2!1sen!2smx"
                    width="320" height="300" allowfullscreen="" loading="lazy"
                    title="Mapa de la ubicación de la sucursal en León" class="map-card-frame"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </article>
            <article class="map-card">
                <h3 class="map-card-title">Aguascalientes</h3>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14803.489315165234!2d-102.2600051258284!3d21.93945907092541!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8429efde9b96b9fb%3A0x9d51615d6bc6ec7e!2sFrancisco%20L%C3%B3pez%20Medrano%20117%2C%20Villas%20de%20Ntra.%20Sra.%20de%20la%20Asunci%C3%B3n%2C%2020126%20Aguascalientes%2C%20Ags.!5e0!3m2!1sen!2smx!4v1754073547746!5m2!1sen!2smx"
                    width="320" height="300" allowfullscreen="" loading="lazy"
                    title="Mapa de la ubicación de la sucursal en Aguascalientes" class="map-card-frame"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </article>
            <article class="map-card">
                <h3 class="map-card-title">Querétaro</h3>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7472.619392639428!2d-100.44182791407113!3d20.534505755580632!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d34580df3139fd%3A0x22818d15577e774d!2sAv.%20Paseo%20Constituyentes%201637%2C%20Los%20Pajaros%2C%2076904%20El%20Pueblito%2C%20Qro.!5e0!3m2!1sen!2smx!4v1754073603787!5m2!1sen!2smx"
                    width="320" height="300" allowfullscreen="" loading="lazy"
                    title="Mapa de la ubicación de la sucursal en Querétaro" class="map-card-frame"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </article>
        </div>
    </section>
</x-layout>
