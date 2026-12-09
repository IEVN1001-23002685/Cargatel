# Cargatel — Sitio Web

> Sitio web corporativo de Cargatel, empresa de logística, fletes y mudanzas en León, Guanajuato, México. Construido con Laravel 12 + MySQL 8.4 + Vite 7.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-ff2d20?logo=laravel)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?logo=php)](https://www.php.net/)
[![Vite](https://img.shields.io/badge/Vite-7.x-646cff?logo=vite)](https://vitejs.dev/)
[![MySQL](https://img.shields.io/badge/MySQL-8.4-4479a1?logo=mysql)](https://www.mysql.com/)

**Producción:** [https://cargatel.com.mx](https://cargatel.com.mx)

---

## Tabla de contenidos

- [Acerca del proyecto](#acerca-del-proyecto)
- [Características](#características)
- [Arquitectura](#arquitectura)
- [Tecnologías](#tecnologías)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Requisitos previos](#requisitos-previos)
- [Instalación](#instalación)
- [Uso](#uso)
- [Rutas](#rutas)
- [Base de datos](#base-de-datos)
- [Correo](#correo)
- [Sitemap](#sitemap)
- [Variables de entorno](#variables-de-entorno)
- [Despliegue](#despliegue)
- [Seguridad](#seguridad)
- [Contribución](#contribución)
- [Licencia](#licencia)

---

## Acerca del proyecto

El sitio web de **Cargatel** presenta los servicios de logística, fletes y mudanzas de la empresa, con más de 25 años de experiencia en traslados locales y foráneos dentro de la República Mexicana.

### Funcionalidades principales

- **Página principal** — Servicios, flota, propuesta de valor y llamados a la acción
- **Cotización en línea** — Formulario de solicitud con envío de correo al cliente y copia a ventas
- **Flota** — Información de unidades, GPS, control de temperatura y conductores certificados
- **Servicios** — Detalle de fletes, mudanzas, volado de muebles y renta de unidades con operador
- **Nosotros** — Historia, experiencia y formulario de contacto
- **SEO** — Metadatos, Open Graph, favicons y sitemap XML generado por Artisan

---

## Características

- Formularios validados en servidor con mensajes de éxito
- Envío de correo mediante `Mail` de Laravel (cotizaciones y contacto)
- Vistas Blade por página con CSS y JavaScript propios
- Diseño responsive con menú móvil accesible
- Fuente local `Sen` sin dependencia de Google Fonts
- Assets procesados con Vite (CSS por página y JS por módulo)
- Sitemap generado con `spatie/laravel-sitemap`

---

## Arquitectura

El proyecto sigue el patrón **MVC de Laravel** con renderizado en servidor mediante Blade:

```text
Navegador → Laravel (routes/web.php)
    → Controlador → Vista Blade (components/layout.blade.php)
    → Vite (CSS/JS) → MySQL (sesiones, caché, colas)
```

### Flujo de datos

```text
Laravel
    ├── Blade (vistas por página)
    ├── Controladores (Home, Cotización, Flota, Servicios, Nosotros)
    ├── Mail (CotizacionMail + plantillas de correo)
    ├── Vite (CSS/JS por página)
    └── MySQL (sesiones, caché, colas y tablas del negocio)
```

---

## Tecnologías

### Backend

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| PHP | ^8.2 (Docker 8.3) | Lenguaje del servidor |
| Laravel | ^12.0 | Framework backend |
| MySQL | 8.4 | Base de datos |
| spatie/laravel-sitemap | ^7.3 | Generación del sitemap |

### Frontend

| Tecnología | Versión | Propósito |
|------------|---------|-----------|
| Vite | ^7.0.4 | Build tool y HMR |
| laravel-vite-plugin | ^2.0.0 | Integración Vite + Laravel |
| CSS propio | — | Estilos base y por página |
| JavaScript (vanilla) | — | Menú, inicio, cotización y flota |

### Infraestructura

| Tecnología | Propósito |
|------------|-----------|
| Docker + Docker Compose | Desarrollo containerizado |
| phpMyAdmin 5.2.3 | Administración de MySQL |
| MySQL 8.4.3 | Base de datos local |

---

## Estructura del proyecto

```text
Cargatel/
├── app/
│   ├── Console/Commands/
│   │   └── GenerateSitemap.php        # Comando Artisan sitemap:generate
│   ├── Http/Controllers/
│   │   ├── HomeController.php
│   │   ├── CotizacionController.php
│   │   ├── FlotaController.php
│   │   ├── ServiciosController.php
│   │   └── NosotrosController.php
│   ├── Mail/
│   │   └── CotizacionMail.php
│   ├── Models/
│   │   ├── Cotizacion.php
│   │   ├── Nosotros.php
│   │   └── User.php
│   └── View/Components/
│       └── Layout.php
├── database/
│   └── migrations/
│       ├── 0001_01_01_000000_create_users_table.php
│       ├── 0001_01_01_000001_create_cache_table.php
│       ├── 0001_01_01_000002_create_jobs_table.php
│       ├── 2025_08_21_204319_create_cotizacions_table.php
│       └── 2025_08_21_204330_create_nosotros_table.php
├── public/
│   ├── icons/                          # Favicons y logotipo SVG
│   ├── image/                          # Imágenes del sitio
│   ├── video/                          # Video institucional
│   ├── sitemap.xml                     # Sitemap generado
│   └── robots.txt
├── resources/
│   ├── css/
│   │   ├── app.css                     # Estilos base y fuente Sen
│   │   └── pages/                      # home, cotizacion, flota, servicios, nosotros
│   ├── fonts/Sen/                      # Fuente variable local
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   ├── inicio.js
│   │   ├── menu.js
│   │   ├── cotizacion.js
│   │   └── flota.js
│   └── views/
│       ├── components/layout.blade.php # Shell HTML, metadatos y navegación
│       ├── home/index.blade.php
│       ├── cotizacion/index.blade.php
│       ├── flota/index.blade.php
│       ├── servicios/index.blade.php
│       ├── nosotros/index.blade.php
│       └── emails/
│           ├── contact.blade.php
│           └── cotizacion.blade.php
├── routes/web.php                      # Rutas públicas
├── Dockerfile                          # PHP 8.3-fpm + Node 24
├── docker-compose.yml                  # app, mysql y phpmyadmin
├── artisan
├── composer.json
├── package.json
└── vite.config.js
```

---

## Requisitos previos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (incluye Docker Compose)

Para ejecución sin Docker (opcional): PHP ≥ 8.2, Composer 2, Node.js ≥ 18, npm y MySQL 8.

---

## Instalación

### Desarrollo local con Docker

```bash
# 1. Clonar
git clone <url-del-repositorio> Cargatel
cd Cargatel

# 2. Configurar entorno
cp .env.example .env
```

Revisa `.env`. Los valores por defecto de `.env.example` deben estar alineados con `docker-compose.yml`:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=cargatel
DB_USERNAME=root
DB_PASSWORD=root
```

```bash
# 3. Levantar contenedores (construye la imagen, instala dependencias y arranca Laravel + Vite)
docker compose up -d --build

# 4. Generar APP_KEY (obligatorio; sin esto Laravel responde 500)
docker compose exec app php artisan key:generate

# 5. Ejecutar migraciones
docker compose exec app php artisan migrate

# 6. (Opcional) Cargar datos de ejemplo
# docker compose exec app php artisan db:seed
```

Servicios disponibles:

| Servicio | URL |
|----------|-----|
| App (Laravel) | http://localhost:8000 |
| Vite (HMR) | http://localhost:5173 |
| phpMyAdmin | http://localhost:8080 |
| MySQL | `localhost:3306` |

### Desarrollo local sin Docker (opcional)

```bash
# Clonar
git clone <url-del-repositorio> Cargatel
cd Cargatel

# Instalar dependencias
composer install
npm install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar MySQL local en .env, luego:
php artisan migrate

# Ejecutar todo (servidor + queue + Vite)
composer run dev
```

---

## Uso

Comandos con Docker (contenedor `app`):

| Comando | Descripción |
|---------|-------------|
| `docker compose up -d --build` | Levantar/reconstruir entorno de desarrollo |
| `docker compose logs -f app` | Ver logs de Laravel/Vite |
| `docker compose exec app php artisan <comando>` | Ejecutar comandos Artisan |
| `docker compose exec app php artisan test --compact` | Ejecutar pruebas (Pest) |
| `docker compose exec app npm run build` | Build de producción (→ `public/build/`) |
| `docker compose exec app php artisan sitemap:generate` | Generar sitemap |
| `docker compose down` | Detener contenedores |

> Si ves `500` y el log muestra `No application encryption key has been specified`, falta `APP_KEY`: ejecuta `docker compose exec app php artisan key:generate`. Si cambias dependencias o el Dockerfile, reconstruye con `docker compose up -d --build`.

---

## Rutas

| Método | Ruta | Vista | Descripción |
|--------|------|-------|-------------|
| GET | `/` | home/index | Página principal |
| GET | `/cotizacion` | cotizacion/index | Formulario de cotización |
| POST | `/cotizacion` | — | Envía la cotización por correo |
| GET | `/flota` | flota/index | Flota y unidades |
| GET | `/servicios` | servicios/index | Servicios de logística |
| GET | `/nosotros` | nosotros/index | Información y contacto |
| POST | `/contact/send` | — | Envía el formulario de contacto |

---

## Base de datos

MySQL con las siguientes tablas:

| Tabla | Descripción |
|-------|-------------|
| `users` | Usuarios de Laravel |
| `cache` / `cache_locks` | Caché de la aplicación (`CACHE_STORE=database`) |
| `jobs` / `job_batches` / `failed_jobs` | Cola de trabajos (`QUEUE_CONNECTION=database`) |
| `sessions` | Sesiones (`SESSION_DRIVER=database`) |
| `cotizacions` | Registro base de cotizaciones |
| `nosotros` | Registro base de la sección Nosotros |

La aplicación depende de las migraciones de sesión, caché y cola, por lo que `php artisan migrate` es obligatorio en el primer arranque.

---

## Correo

Los formularios de **cotización** y **contacto** envían correo de forma **síncrona**:

- `CotizacionController` → `App\Mail\CotizacionMail` (cliente + copia a `ventas@cargatel.com.mx`)
- `NosotrosController` → plantilla `resources/views/emails/contact.blade.php`

Con la configuración por defecto (`MAIL_MAILER=log`) los correos se escriben en `storage/logs/laravel.log`. Para probar el envío real, ajusta en `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.tu-proveedor.com
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS="no-reply@cargatel.com.mx"
```

---

## Sitemap

```bash
docker compose exec app php artisan sitemap:generate
```

Genera `public/sitemap.xml` con las rutas `home`, `cotizacion`, `flota`, `servicios` y `nosotros`. La URL base se toma de `APP_URL`, así que en producción debe apuntar al dominio real.

---

## Variables de entorno

### Desarrollo (`.env`)

| Variable | Descripción |
|----------|-------------|
| `APP_KEY` | Clave de Laravel |
| `APP_URL` | URL base de la aplicación |
| `DB_HOST` | Host de MySQL (`mysql` en Docker) |
| `DB_DATABASE` | Nombre de la base de datos (`cargatel`) |
| `DB_USERNAME` | Usuario de MySQL |
| `DB_PASSWORD` | Contraseña de MySQL |
| `DB_ROOT_PASSWORD` | Contraseña root de MySQL (solo Docker) |
| `MAIL_MAILER` | Driver de correo (`log` en desarrollo) |
| `SESSION_DRIVER` | Driver de sesión (`database`) |
| `QUEUE_CONNECTION` | Driver de cola (`database`) |
| `CACHE_STORE` | Driver de caché (`database`) |

---

## Despliegue

El repositorio no define todavía un pipeline de CI/CD. Para producción:

1. `composer install --no-dev --optimize-autoloader`
2. `npm ci && npm run build`
3. Configurar `.env` de producción (sin secretos en el repositorio)
4. `php artisan migrate --force`
5. `php artisan optimize`
6. Servir `public/` con el dominio configurado en `APP_URL`

---

## Seguridad

Nunca subir al repositorio:

- `.env` con credenciales reales
- `APP_KEY`
- Credenciales de MySQL
- Credenciales SMTP
- Tokens de acceso

---

## Contribución

Las contribuciones son bienvenidas. Para cambios grandes, por favor abre un issue primero.

1. Haz fork del repositorio
2. Crea una rama para tu feature (`git checkout -b feature/nueva-funcionalidad`)
3. Haz commit de tus cambios (`git commit -m 'Agregar nueva funcionalidad'`)
4. Push a la rama (`git push origin feature/nueva-funcionalidad`)
5. Abre un Pull Request

---

## Licencia

Distribuido bajo la licencia MIT. Consulta [LICENSE](LICENSE) para más información.

---

**Desarrollado por Saul Reyna Guerra**
