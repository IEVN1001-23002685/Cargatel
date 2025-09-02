<x-layout>
    @vite(['resources/css/app.css', 'resources/css/pages/flota.css', 'resources/js/flota.js'])

    <section id="first-section">
        <div class="container">
            <div class="slide">
                <div class="item" style="background-image: url('{{ asset('image/flota/img-20250614-17.webp') }}');">
                    <div class="content">
                        <h2 class="name">Camioneta pickup doble cabina</h2>
                        <p class="des">
                            Su versatilidad la hace ideal para fletes ligeros, mudanzas pequeñas o
                            entregas urgentes en zonas con calles estrechas.
                        </p>
                    </div>
                </div>
                <div class="item" style="background-image: url('{{ asset('image/flota/img-20250614-13.webp') }}');">
                    <div class="content">
                        <h2 class="name">Rabón o camión rígido 1 eje</h2>
                        <p class="des">
                            Económico, muy maniobrable para mudanzas urbanas y traslado de paquetería ligera.
                        </p>
                    </div>
                </div>
                <div class="item" style="background-image: url('{{ asset('image/flota/img-20250614-07.webp') }}');">
                    <div class="content">
                        <h2 class="name">Torton caja seca 2 ejes</h2>
                        <p class="des">
                            Excelente para traslado de carga volumétrica en palets o muebles, gracias a su caja
                            cerrada protectora.
                        </p>
                    </div>
                </div>
                <div class="item" style="background-image: url('{{ asset('image/flota/img-20250614-15.webp') }}');">
                    <div class="content">
                        <h2 class="name">Torton plataforma</h2>
                        <p class="des">
                            Permite transporte abierto de mercancía voluminosa, materiales de construcción o
                            maquinaria de tamaño medio.
                        </p>
                    </div>
                </div>
                <div class="item" style="background-image: url('{{ asset('image/flota/img-20250614-18.webp') }}');">
                    <div class="content">
                        <h2 class="name">Plataforma lowboy o cama baja</h2>
                        <p class="des">
                            Ideal para transportar maquinaria pesada o vehículos grandes, aprovechando su perfil más
                            bajo.
                        </p>
                    </div>
                </div>
            </div>
            <div class="button">
                <button class="anterior" aria-label="Anterior">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-left" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
                    </svg>
                </button>
                <button class="siguiente" aria-label="Siguiente">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-arrow-right" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8" />
                    </svg>
                </button>
            </div>
    </section>
</x-layout>
