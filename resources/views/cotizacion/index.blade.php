<x-layout>
    @vite(['resources/css/app.css', 'resources/css/pages/cotizacion.css', 'resources/js/cotizacion.js'])
    <script type="module"
        src="https://ajax.googleapis.com/ajax/libs/@googlemaps/extended-component-library/0.6.11/index.min.js"></script>
    <section id="first-section" aria-labelledby="hero-title">
        <section class="section-hero" aria-labelledby="hero-title">
            <div class="container-image">
                <img class="image-house" src="{{ asset('image/cotizacion/img-20250614-14.webp') }}"
                    alt="Modern corporate house with glass walls and interior lighting" loading="lazy" />
            </div>
            <div class="container-text">
                <h2 class="title-hero">Prueba nuestro servicio de cotización</h2>
                <ul>
                    <li class="list-item">
                        Da click en "Comenzar" para iniciar tu cotización.
                    </li>
                    <li class="list-item">
                        Completa el formulario paso a paso.
                    </li>
                    <li class="list-item">
                        Revisa los datos para tu cotización.
                    </li>
                    <li class="list-item">
                        Recibe tu cotización personalizada por correo electrónico.
                    </li>
                    <li class="list-item">
                        ¡Listo! Tu cotización está lista para ser revisada y espera a que un agente se comunique
                        contigo.
                    </li>
                </ul>
                <button class="main-button activar" aria-label="Iniciar formulario">Comenzar</button>
            </div>
        </section>
    </section>
    <section id="second-section" aria-labelledby="form-title">
        <gmpx-api-loader key="AIzaSyCwsiUTGgsx-j_9wdJ96QpJF6ez_7pbIA4" solution-channel="GMP_GE_placepicker_v2">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }} </div>
            @endif
            <form action="{{ route('cotizacion.store') }}" method="POST" id="formulario" class="formulario-contacto">
                @csrf
                <fieldset class="form-step active">
                    <legend class="title-form">¡Hola! Comencemos con tu nombre</legend>
                    <label for="name" class="office-title">Nombre:</label>
                    <input type="text" id="name" name="name" placeholder="Ingresa tu nombre"
                        class="input-field" required />
                    <button type="button" class="next-btn main-button">Siguiente</button>
                </fieldset>
                <fieldset class="form-step">
                    <legend class="title-form">Perfecto, ahora tu correo electrónico</legend>
                    <label for="email" class="office-title">Correo electrónico:</label>
                    <input type="email" id="email" name="email" placeholder="Ingresa tu correo electrónico"
                        class="input-field" required />
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">También necesitamos tu número de teléfono</legend>
                    <label for="phone" class="office-title">Teléfono:</label>
                    <input type="tel" id="phone" name="phone" placeholder="Ingresa tu número"
                        class="input-field" required />
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">¿Cuándo necesitas el servicio?</legend>
                    <label for="fecha" class="office-title">Fecha:</label>
                    <input type="date" name="fecha" id="fecha" class="input-field" required>
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">¿Dónde inicia tu mudanza?</legend>
                    <label for="place-picker-box" class="office-title">Dirección de inicio:</label>
                    <div id="place-picker-box">
                        <div id="place-picker-container">
                            <gmpx-place-picker class="place-picker" placeholder="Ingresa tu dirección">
                            </gmpx-place-picker>
                        </div>
                    </div>
                    <label for="origin" class="office-title">Tipo de edificio:</label>
                    <select id="origin" name="origin" class="input-field" required>
                        <option value="">Selecciona una opción</option>
                        <option value="casa">Casa</option>
                        <option value="departamento">Departamento</option>
                        <option value="oficina">Oficina</option>
                    </select>
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">¿Cuál es la dirección de destino?</legend>
                    <label for="place-picker-box" class="office-title">Dirección de destino:</label>
                    <div id="place-picker-box">
                        <div id="place-picker-container">
                            <gmpx-place-picker class="place-picker" placeholder="Ingresa tu dirección">
                            </gmpx-place-picker>
                        </div>
                    </div>
                    <label for="destination" class="office-title">Tipo de edificio:</label>
                    <select id="destination" name="destination" class="input-field" required>
                        <option value="">Selecciona una opción</option>
                        <option value="casa">Casa</option>
                        <option value="departamento">Departamento</option>
                        <option value="oficina">Oficina</option>
                    </select>
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">Indícanos cuántos artículos transportarás</legend>
                    <label for="articulos" class="office-title">Número de artículos</label>
                    <input type="number" id="articulos" name="articulos"
                        placeholder="Ingresa el número de artículos" class="input-field" required />
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="button" class="next-btn main-button">Siguiente</button>
                    </div>
                </fieldset>

                <fieldset class="form-step">
                    <legend class="title-form">¡Listo! Revisa tus datos y envía tu solicitud</legend>
                    <p class="office-title">¿Listo para enviar tu solicitud?</p>
                    <p class="confirmation-text">Haz clic en "Enviar" para completar el formulario.</p>
                    <div class="form-nav">
                        <button type="button" class="prev-btn main-button">Atrás</button>
                        <button type="submit" class="main-button">Enviar</button>
                    </div>
                </fieldset>
            </form>
    </section>
</x-layout>
