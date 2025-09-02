import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/css/pages/home.css',
                'resources/css/pages/cotizacion.css',
                'resources/css/pages/flota.css',
                'resources/css/pages/servicios.css',
                'resources/css/pages/nosotros.css'],
            refresh: true,
        }),
    ],
});
