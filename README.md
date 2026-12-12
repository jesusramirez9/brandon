# Brandon Moreno · Landing + panel administrativo

Landing page de una sola página para **Brandon Moreno** (cumbia peruana en vivo) con panel administrativo.
Todo el contenido de la web se edita desde `/admin` y se guarda en la base de datos.

**Stack:** Laravel 13 · Livewire 4 (incluye Alpine.js) · Tailwind CSS 4 (`@tailwindcss/vite`, configuración CSS-first) · Laravel Fortify · Vite.

## Instalación

```bash
composer install
cp .env.example .env        # completa las variables (ver abajo)
php artisan key:generate
php artisan migrate --seed  # tablas + usuario admin + contenido inicial
npm install
npm run build
php artisan queue:work      # envía los correos de solicitudes (cola)
```

En desarrollo: `composer run dev` (servidor, cola y Vite a la vez).

Coloca los videos y fotos en `public/media/` (ver `public/media/LEEME.txt`):
`video-1.mp4` … `video-4.mp4`, `img-a.jpeg` … `img-g.jpeg`.

## Variables `.env`

| Variable | Uso |
|---|---|
| `APP_URL` | URL pública (para Open Graph y JSON-LD) |
| `DB_*` | Base de datos (MySQL) |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | Envío de correos |
| `QUEUE_CONNECTION=database` | Cola de correos |
| `WHATSAPP_NUMBER=51912144739` | WhatsApp por defecto (editable en Ajustes) |
| `BOOKING_EMAIL=correo-del-cliente@gmail.com` | Correo que recibe las solicitudes (editable en Ajustes) |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Usuario administrador que crea el seeder |
| `GA4_MEASUREMENT_ID`, `META_PIXEL_ID` | Opcionales: medición (`generate_lead`, `contact`, `sponsor_click`) |

Los valores de `.env` se leen solo desde `config/services.php` y `config/landing.php`.

## Panel administrativo

Ingresa en **`/admin/login`** (Fortify, sin registro público). Rate limit: 5 intentos/minuto por correo + IP.

| Módulo | Ruta | Qué hace |
|---|---|---|
| Resumen | `/admin` | Solicitudes nuevas, próxima presentación, últimas solicitudes |
| Solicitudes | `/admin/solicitudes` | Estado (nueva / contactado / cerrado), WhatsApp al cliente, filtro, exportar CSV |
| Agenda | `/admin/agenda` | Presentaciones: crear/editar en modal, publicar/ocultar, eliminar |
| Repertorio | `/admin/repertorio` | Tributos y canciones, reordenar |
| Paquetes | `/admin/paquetes` | Campos, ítems (uno por línea), precio, destacado único |
| Multimedia | `/admin/multimedia` | Subir MP4 (≤ 50 MB) y fotos (≤ 5 MB), generar poster, sección, visible, orden |
| Preguntas | `/admin/preguntas` | FAQ en línea |
| Ajustes | `/admin/ajustes` | Portada, contacto, Live TikTok, redes, auspiciador (logo) y textos de secciones |
| Perfil | `/admin/perfil` | Cambiar contraseña y activar verificación en dos pasos |

Los módulos con borradores muestran **"Cambios sin publicar"**. Con **Publicar cambios** se guarda todo y se limpia la caché de la landing
(`Cache::rememberForever`; la caché guarda arrays planos porque `cache.serializable_classes` está en `false`).

> Los archivos subidos desde el panel se guardan en `public/media/uploads` (no hace falta `storage:link`).
> Al cambiar de servidor, copia esa carpeta y ejecuta `php artisan media:check` para verificar que no falte ninguno
> (`--fix` mueve subidas antiguas de `storage/app/public`).

> Para subir videos de 50 MB, sube también `upload_max_filesize` y `post_max_size` de PHP a 64M (XAMPP trae 40M).

## Estructura

- `routes/web.php`: landing (`Route::view('/', 'landing')`) y grupo `auth` de `/admin`
- `resources/views/landing.blade.php` + `resources/views/components/landing/*`: secciones de la página
- `app/Livewire/ContactForm.php`, `app/Livewire/Agenda.php`: componentes públicos
- `app/Livewire/Admin/*`: un componente por módulo del panel (`admin.shows-manager`, etc.)
- `app/Support/Landing.php` + helper `setting('key')`: contenido cacheado
- `app/Mail/NuevaSolicitud.php` + `resources/views/mail/nueva-solicitud.blade.php`
- `config/landing.php`: contenido inicial (seeders) y valores por defecto
- `resources/css/app.css`: `@import "tailwindcss"` + `@theme` con los tokens de la marca

## Tests

```bash
php artisan test
```
