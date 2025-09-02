<x-layout>
    @vite(['resources/css/app.css', 'resources/css/pages/nosotros.css'])

    <section id="first-section" aria-labelledby="quienes-somos">
        <div class="parent">
            <article class="div1">
                <h2 class="main-title">Quiénes somos</h2>
                <p class="second-subtitle">
                    Desde 1998, Cargatel se ha consolidado como una empresa de transporte y logística con raíces
                    leonesas, respaldada por más de 25 años de experiencia en el sector del autotransporte. Nuestra
                    trayectoria nos ha permitido crecer junto a nuestros clientes, brindando soluciones eficientes,
                    seguras y adaptadas a cada necesidad.
                </p>
                <br>
                <p class="second-subtitle">
                    Nos especializamos en mudanzas, fletes y traslados, ofreciendo un servicio integral que combina
                    puntualidad, profesionalismo y confianza. Cada proyecto que emprendemos lo asumimos como un
                    compromiso, asegurándonos de que tus bienes lleguen a su destino en perfectas condiciones y
                    dentro del tiempo establecido.
                </p>
                <br>
                <p class="second-subtitle">
                    En Cargatel no solo movemos objetos, trasladamos tranquilidad y confianza. Nuestro equipo humano
                    altamente capacitado y nuestra flota equipada garantizan la calidad en cada servicio,
                    reafirmando nuestra misión de ser tu aliado estratégico en transporte y logística.
                </p>
                <section class="container">
                    <div class="statistics-container" role="group" aria-label="Años de experiencia">
                        <span class="statistics">+25</span>
                        <p class="statistics-description">Años de experiencia</p>
                    </div>
                    <div class="statistics-container" role="group" aria-label="Cobertura nacional">
                        <span class="statistics">95%</span>
                        <progress value="95" max="100"></progress>
                        <p class="statistics-description">Cobertura del país</p>
                    </div>
                </section>
            </article>
            <figure class="div2">
                <img src="{{ asset('image/nosotros/img-20250614-02-video.webp') }}"
                    alt="Camión de carga de Cargatel en ruta" width="100%" height="100%" class="main-image"
                    loading="lazy">
            </figure>
        </div>
    </section>
    <section id="second-section">
        <h2 class="main-title">Nuestra misión</h2>
        <p class="second-subtitle">
            Proporcionar servicios de transporte y logística de alta calidad, adaptados a las necesidades de
            nuestros clientes, garantizando seguridad, puntualidad y un servicio excepcional.
        </p>
        <video controls preload="metadata" poster="{{ asset('image/nosotros/img-20250614-02-video.webp') }}"
            class="video-institucional">
            <source src="{{ asset('video/vid-20250627-wa0001.mp4') }}" type="video/mp4">
            <source src="{{ asset('video/vid-20250627-wa0001.webm') }}" type="video/webm">
        </video>
    </section>
    <section id="third-section">
        <header class="contact-info" role="banner" aria-labelledby="contact-title">
            <h2 class="main-title">Estamos para ayudarte</h2>
            <p class="second-subtitle">
                ¿Tienes preguntas, comentarios o deseas más información sobre nuestros servicios? Completa el
                siguiente formulario y atenderemos tu consulta lo antes posible. En Cargatel, tu mensaje siempre es
                importante.
            </p>
        </header>
        <div class="contact-content">
            <article class="contact-form" aria-labelledby="form-title">
                <h2 class="form-title">Contáctanos</h2>
                <div class="office-info">
                    <h3 class="office-title">Ventas</h3>
                    <a href="mailto:ventas@cargatel.com.mx" aria-label="Enviar correo a ventas@cargatel.com.mx"
                        class="mail-info">
                        ventas@cargatel.com.mx
                    </a>
                    <h3 class="office-title">Cotizaciones</h3>
                    <a href="mailto:cotizaciones@cargatel.com.mx"
                        aria-label="Enviar correo a cotizaciones@cargatel.com.mx" class="mail-info">
                        cotizaciones@cargatel.com.mx
                    </a>
                    <h3 class="office-title">Llámanos</h3>
                    <address>
                        <a href="tel:+4777176399" class="mail-info">
                            477 717 6399
                        </a>
                    </address>
                    <h3 class="office-title">Oficina</h3>
                    <address>
                        <a href="tel:+4777172751" class="mail-info">
                            477 717 2751
                        </a>
                    </address>
                    <h3 class="office-title">WhatsApp</h3>
                    <p class="office-description">
                        Si lo prefieres, envíanos un mensaje directo a nuestro WhatsApp para contratar un servicio
                        o resolver tus dudas de forma rápida y sencilla.
                        <br>
                        ¡Haz clic en el botón y contáctanos al instante!
                    </p>
                    <button class="social-network-button" aria-label="Enviar mensaje por WhatsApp"
                        onclick="window.open('https://api.whatsapp.com/send?phone=+524772170049&text=Hola,%20me%20gustar%C3%ADa%20saber%20m%C3%A1s%20sobre%20sus%20servicios%20de%20mudanzas%20y%20las%20opciones%20que%20ofrecen.%20Gracias%20%F0%9F%99%8F.', '_blank')">
                        <span>WhatsApp</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                            class="bi bi-whatsapp" viewBox="0 0 16 16">
                            <path
                                d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                        </svg>
                    </button>
                </div>
            </article>
            <article class="contact-form" aria-labelledby="form-title">
                <h2 class="form-title">Formulario de contacto</h2>
                <form action="{{ route('contact.send') }}" method="post" autocomplete="on" class="formulario-contacto">
                    @csrf
                    <label for="name" class="office-title">Nombre:</label>
                    <input type="text" id="name" name="name" placeholder="Ingresa tu nombre"
                        class="input-field" required>
                    <label for="email" class="office-title">Correo electrónico:</label>
                    <input type="email" id="email" name="email" placeholder="Ingresa tu correo electrónico"
                        class="input-field" required>
                    <label for="subject" class="office-title">Asunto:</label>
                    <select name="subject" id="subject" class="input-field" required>
                        <option value="comentario">Comentario</option>
                        <option value="cotizacion">Cotización</option>
                        <option value="soporte">Soporte</option>
                        <option value="facturacion">Facturación</option>
                        <option value="otros">Otros</option>
                    </select>
                    <label for="message" class="office-title">Mensaje:</label>
                    <textarea id="message" name="message" rows="4" placeholder="Escribe tu mensaje" class="input-field"
                        required>
                    </textarea>
                    <button type="submit" class="main-button">Enviar</button>
                </form>
            </article>
        </div>
    </section>
</x-layout>
