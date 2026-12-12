# PROMPT — Landing page "Brandon Moreno" (Laravel 13 + Livewire 4 + Tailwind CSS 4)

Actúa como desarrollador senior full-stack. Construye una landing page profesional, de una sola página, para **Brandon Moreno**, cantante de cumbia peruana que ofrece shows en vivo para eventos. Objetivo: captar clientes y convertir visitas en solicitudes por **formulario** y **WhatsApp**.

## 1. Stack y requisitos técnicos

- **Laravel 13** (PHP 8.3+), proyecto nuevo con `laravel new brandon-moreno`.
- **Livewire 4** para el formulario de contacto (usa las convenciones de Livewire 4; puede ser componente de un solo archivo o clase + vista).
- **Tailwind CSS 4** con `@tailwindcss/vite` y configuración CSS-first (`@theme` en `resources/css/app.css`, sin `tailwind.config.js`).
- **Alpine.js** (incluido con Livewire) para menú móvil y control de sonido de videos.
- Vite para assets. Sin jQuery ni librerías extra.
- **Laravel Fortify** para la autenticación del panel administrativo (sin Jetstream ni starter kit).
- Envío de correo con Mailable + cola (`ShouldQueue`) y guardado de cada solicitud en base de datos.
- Mobile-first, totalmente responsive (320px → 1440px+).
- Idioma: español (Perú). `lang="es"`.

## 2. Datos del cliente

- Nombre artístico: **Brandon Moreno**
- WhatsApp / Booking: **912 144 739** → enlace `https://wa.me/51912144739`
- Redes: **@brandonmorenooficial** (TikTok, Instagram, Facebook, YouTube)
- Live en TikTok: **todos los viernes, 4 PM**
- Lema (texto literal del afiche): "Amenizamos todo tipo de eventos: cumpleaños, bautizos, matrimonios, eventos privados, entre otros."

Variables `.env`:
```
WHATSAPP_NUMBER=51912144739
BOOKING_EMAIL=correo-del-cliente@gmail.com
```
Expón estos valores vía `config/services.php` (no uses `env()` fuera de config).

## 3. Identidad visual

Inspirada en sus afiches: escenario de noche, luces neón violeta y letras doradas/plateadas.

Tokens en `@theme`:
```css
@theme {
  --color-ink: #0d0912;        /* fondo principal */
  --color-panel: #140e1c;      /* tarjetas */
  --color-muted: #a89bb6;      /* texto secundario */
  --color-soft: #c9bfd4;       /* párrafos */
  --color-gold: oklch(0.84 0.15 85);   /* acento principal / CTAs */
  --color-violet: oklch(0.72 0.2 300); /* acento secundario */
  --color-wa: #25d366;         /* WhatsApp */
  --font-display: "Anton", sans-serif;   /* títulos en MAYÚSCULAS */
  --font-sans: "Archivo", sans-serif;    /* textos */
}
```
- Google Fonts: Anton + Archivo (400–700).
- Títulos de sección: Anton, mayúsculas, `clamp(44px, 6vw, 76px)`, `leading-[.95]`.
- Eyebrows: 13px, bold, `tracking-[.18em]`, mayúsculas, color gold o violet (alternando).
- Tarjetas: `bg-panel`, borde `white/10`, `rounded-[18px–20px]`.
- Botones tipo píldora (`rounded-full`). CTA principal dorado con texto `#1a1020`; WhatsApp verde `#25d366` con texto `#06240f`.
- Contenedor máx. 1200px, padding lateral 16px (móvil) / 48px (desktop).
- `scroll-behavior: smooth` y `scroll-margin-top: 80px` en secciones con id.
- Sin emojis, sin degradados agresivos.

## 4. Assets (en `public/media/`)

| Archivo | Contenido |
|---|---|
| `video-1.mp4` … `video-4.mp4` | Videos verticales 9:16 del show en vivo (set de TV) |
| `img-a.jpeg` | Afiche "CONTRATOS" (1230×1278) |
| `img-b/c/d/e.jpeg` | Fotos verticales de la orquesta en escenario (900×1600) |
| `img-f.jpeg` | Brandon sentado en el campo, "..en cumbia?" (1080×1248) |
| `img-g.jpeg` | Afiche "Todos los viernes LIVE TikTok 4PM" (1210×1599) |

Comprime los videos (H.264, 720p, sin audio en el del hero) y usa `preload="metadata"` + `poster`.

## 5. Estructura de la página (en este orden)

### 5.1 Header fijo
- Logo texto: "BRANDON" blanco + "MORENO" dorado (Anton, 22px).
- Links: Eventos, Videos, Repertorio, Agenda, Paquetes + botón dorado **Contratar** (→ #contacto).
- Fondo degradado `ink/90 → transparente`.
- **Móvil (<640px):** ocultar links, mostrar botón hamburguesa (44×44) que abre panel desplegable con: Eventos, Videos, Repertorio, Paquetes, Preguntas. Se cierra al tocar un link o fuera (Alpine `@click.outside`).

### 5.2 Hero (`#inicio`) — 100vh
- Video de fondo `video-1.mp4` (autoplay, muted, loop, playsinline, object-cover, poster `img-c.jpeg`).
- Overlay: `linear-gradient(180deg, rgba(13,9,18,.35) 0%, rgba(13,9,18,.2) 35%, rgba(40,12,70,.75) 70%, #0d0912 100%)`.
- Contenido alineado abajo-izquierda:
  - Eyebrow dorado con punto: "Contratos · Cumbia en vivo"
  - H1 "BRANDON / MORENO" en Anton, `clamp(64px, 13vw, 184px)`, `leading-[.88]`, sombra violeta.
  - Lema (texto literal de la sección 2).
  - Botones: **WhatsApp 912 144 739** (verde con ícono) y **Cotizar mi evento** (borde blanco → #contacto).

### 5.3 Eventos (`#eventos`)
Dos columnas (una en móvil):
- Izquierda: eyebrow "Para cada celebración", título "Tu fiesta, en cumbia", párrafo: "Show en vivo con orquesta completa: voces, teclado, acordeón y baile. Llevamos la energía de la televisión a tu evento, en Lima y provincias." Grid 2×3 de celdas separadas por 1px:
  - Cumpleaños — Sorpresas y serenatas
  - Bautizos — Celebración familiar
  - Matrimonios — Fiesta y hora loca
  - Eventos privados — Empresas y aniversarios
  - Ceremonias — Promociones y graduaciones
  - Fiestas — Y todo tipo de evento
- Derecha: afiche `img-a.jpeg` con sombra violeta `0 30px 80px rgba(120,40,220,.35)`.

### 5.4 Videos (`#videos`)
- Fondo `from-ink via-[#1b0b2e] to-ink`.
- Eyebrow "Míralo en vivo", título "Así suena tu evento", nota "Toca cualquier video para activar el sonido."
- Grid de 4 videos 9:16 (4 columnas desktop, **2 columnas en móvil**), autoplay muted loop.
- Cada tarjeta: título abajo (Show en vivo / Orquesta completa / En televisión / Pura cumbia; ocultar título en móvil) + badge "Activar sonido" / "Sonido ON" (dorado cuando está activo).
- Al tocar: activa sonido de ese video (reinicia a 0s) y silencia los demás; tocar de nuevo lo silencia. Implementar con Alpine.

### 5.5 Repertorio (`#repertorio`)
- Eyebrow "Repertorio", título "Tributo a los grandes de la cumbia", nota: "Los clásicos que todos bailan, interpretados en vivo. ¿Tienes una canción favorita? Pídela al reservar."
- 4 tarjetas (4 cols desktop / 2 tablet / 1 móvil), cada una con "Tributo a" (dorado) + nombre del grupo (Anton 32px) + lista numerada 01, 02, 03:
  - **Grupo Néctar:** El arbolito · La culebrita · Mix Néctar
  - **Grupo Guinda:** Mi primer amor · Sé que te amaré · Mi gran amor
  - **Chacalón Jr.:** Soy muchacho provinciano · Viento · Mix Chacalón
  - **La Única Tropical:** Partido en dos · Cuál adiós · Mi gran amor
- Guarda el repertorio en `config/landing.php` (o tabla) para editarlo sin tocar vistas.

### 5.6 Galería
Tres fotos (`img-e`, `img-f`, `img-d`) 4:5, `rounded-[18px]`. **Móvil:** primera foto a todo el ancho (4:3), las otras dos lado a lado.

### 5.7 Live TikTok
Banner `rounded-3xl`, degradado `from-[#2a0d52] via-[#4b14a0] to-[#2a0d52]`, dos columnas:
- Eyebrow "Live en TikTok", título "Todos los viernes **4 PM**" (4 PM en dorado), texto "Conéctate al live y escucha el repertorio antes de contratar.", píldoras a TikTok, Instagram, Facebook, YouTube.
- Imagen `img-g.jpeg` (object-top, máx. 560px alto).

### 5.8 Agenda — Próximas presentaciones (`#agenda`), administrable
Eyebrow "Agenda", título "Próximas presentaciones", nota "Encuéntranos en vivo. Las fechas libres se pueden reservar para tu evento."

**Vista pública (componente Livewire `agenda`)**, 2 columnas (1 en móvil):
- Calendario mensual (lunes primero) en tarjeta `bg-panel`: flechas ‹ › (44×44) para cambiar de mes, nombre del mes en Anton, grilla 7 columnas de días cuadrados.
  - Día con presentación: fondo `rgba(160,80,255,.22)`, texto blanco bold y punto dorado abajo.
  - Hoy: borde dorado. Día seleccionado: fondo dorado.
  - Leyenda: Presentación / Hoy.
- Lista de presentaciones del mes: bloque fecha (día de la semana dorado + número en Anton), título, lugar · ciudad, hora · info de entradas · link "Ver mapa". Al tocar un día, se resalta su presentación en la lista.
- Mes sin presentaciones: mensaje "Sin presentaciones este mes. Todas las fechas están disponibles para tu evento." + botón "Reservar una fecha" (→ #contacto).
- Solo muestra registros con `is_published = true`.
- JSON-LD `MusicEvent` por cada presentación pública futura.

**Modelo y migración `shows`:** `title`, `date`, `time`, `venue`, `city`, `ticket_info` (nullable), `maps_url` (nullable), `is_published` (bool, default true), timestamps.

**Panel administrativo (`/admin/agenda`)**, protegido con middleware `auth`:
- Login con el starter kit oficial de Livewire de Laravel 13 (deshabilitar registro público; crear el usuario admin con seeder).
- Componente Livewire `admin.shows-manager` con layout `layouts.admin` (`noindex`).
- Listado con filtros Próximas / Pasadas / Todas, paginado.
- Crear / editar en formulario (título, fecha, hora, lugar, ciudad, entradas, link de Google Maps, checkbox "Publicar en la web") con validación.
- Toggle Publicado/Oculto y eliminar con `wire:confirm`.
- Mensajes flash de confirmación. Mismo estilo visual que la landing.
- (Opcional) Policy/Gate `manage-shows` para restringir a administradores.

### 5.9 Paquetes (`#paquetes`)
Eyebrow "Paquetes", título "Elige tu show". 3 tarjetas:
1. **Serenata** · 30 min — Brandon Moreno con pistas. Ideal para sorpresas de cumpleaños y aniversarios. · Voz en vivo · Sonido incluido · 6 a 8 canciones · botón "Cotizar serenata"
2. **Show completo** · 1 hora — *destacado* (borde dorado, fondo `linear-gradient(160deg,#3a1170,#1b0b2e)`, etiqueta "Más pedido") — Orquesta en vivo con voces, teclado, acordeón y bailarina. · Orquesta completa · Repertorio a elección · Hora loca cumbiera · "Cotizar show"
3. **Evento a medida** · 2 h o más — Para matrimonios, empresas y eventos grandes. Armamos el show según tu evento. · Orquesta completa · Sonido e iluminación · Coordinación del evento · "Cotizar a medida"

Pie de cada tarjeta: "Precio a cotizar" + botón blanco. Al hacer clic, ir a #contacto y **preseleccionar el tipo de paquete** en el formulario (evento Livewire / Alpine dispatch).

### 5.10 Preguntas frecuentes (`#faq`)
Dos columnas: título "Antes de reservar" + acordeón `<details>`:
- ¿En qué zonas se presentan? — En toda Lima y provincias. Para eventos fuera de Lima se coordina movilidad y viáticos.
- ¿Cuánto dura el show? — Desde 30 minutos (serenata) hasta 2 horas o más. Lo definimos según tu evento.
- ¿Llevan sonido propio? — Sí. Todos los paquetes incluyen sonido; la iluminación se incluye en eventos a medida.
- ¿Cómo separo la fecha? — Escríbenos por WhatsApp o llena el formulario. La fecha queda separada con un adelanto.
- ¿Puedo pedir canciones? — Claro. Envíanos tu lista al reservar y la incluimos en el repertorio.

Agrega JSON-LD `FAQPage` con estas preguntas.

### 5.11 Contacto (`#contacto`) — componente Livewire `contact-form`
Izquierda: eyebrow "Booking", título "Reserva tu fecha", texto "Cuéntanos de tu evento y te enviamos una cotización. Para una respuesta inmediata, escríbenos por WhatsApp." + tarjeta WhatsApp con "912 144 739" en Anton 36px.

Derecha, formulario (2 columnas desktop / 1 móvil):
| Campo | Tipo | Validación |
|---|---|---|
| Nombre | text | required, min:2, max:80 |
| Celular | tel | required, regex `/^9\d{8}$/` (quitar espacios antes) — mensaje: "Celular de 9 dígitos, empieza con 9." |
| Fecha | date | nullable, after_or_equal:today |
| Tipo de evento | select | Cumpleaños, Bautizo, Matrimonio, Evento privado, Ceremonia, Otro |
| Paquete | select | Serenata, Show completo, Evento a medida, No sé aún |
| Distrito / ciudad | text | nullable, max:120 |
| Mensaje | textarea | nullable, max:1000 — placeholder "Número de invitados, horario, detalles…" |

- Usa atributos `#[Validate]` y `wire:model.blur` en nombre/celular (validación en tiempo real).
- Errores en `#ff7a9a` bajo cada campo, borde del input en el mismo color.
- Botón dorado "SOLICITAR COTIZACIÓN" con estado `wire:loading` → "Enviando…".
- Anti-spam: campo honeypot oculto + `RateLimiter` (3 envíos / 10 min por IP).
- Al enviar: guardar en tabla `booking_requests` (migración + modelo), enviar Mailable `NuevaSolicitud` en cola a `BOOKING_EMAIL` (asunto: "Nueva solicitud: {tipo} – {nombre}", con link wa.me al celular del cliente).
- Estado de éxito: círculo dorado con ✓, "¡Solicitud enviada!", "Gracias, {nombre}. Te contactaremos pronto al {celular}.", botones **Confirmar por WhatsApp** (mensaje prellenado: "Hola Brandon, quiero cotizar un show para mi {tipo} el {fecha} en {lugar}. Soy {nombre}.") y **Enviar otra**.

### 5.12 Auspiciador oficial — Trepstom.com
Esta web es una **colaboración con Trepstom.com (auspiciador oficial)**. Antes del footer, tarjeta ancha clicable (`bg-panel`, borde `white/10`, hover borde dorado, `rounded-[20px]`) que enlaza a `https://trepstom.com` (`target="_blank" rel="noopener"`):
- Eyebrow dorado "Auspiciador oficial"
- "TREPSTOM.COM" en Anton, `clamp(32px,4vw,44px)`
- Texto: "Esta web es una colaboración entre Brandon Moreno y Trepstom.com."
- Botón blanco "Visitar Trepstom.com"
- Si Trepstom entrega logo, reemplazar el texto por el logo (SVG/PNG en `public/media/trepstom.svg`).
- Agregar Trepstom en el JSON-LD como `sponsor` (Organization, url https://trepstom.com) y medir clics con evento `sponsor_click`.

### 5.13 Footer
Borde superior `white/10`. "BRANDON MORENO" (Anton), "@brandonmorenooficial" y "En colaboración con **Trepstom.com**" (link dorado a https://trepstom.com).

### 5.14 Botón flotante WhatsApp
Fijo abajo-derecha (20px), círculo 60px verde, ícono blanco, animación de pulso (`box-shadow` 0 → 18px, 2.2s infinito), `aria-label="Escríbenos por WhatsApp"`, mensaje prellenado "Hola Brandon, quiero información para contratar el show."

## 6. Responsive (obligatorio)
- Breakpoints Tailwind: `sm` 640, `md` 768, `lg` 1024.
- Tipografía fluida con `clamp()`.
- Probar en 360px, 390px, 768px, 1024px, 1440px. Sin scroll horizontal (`overflow-x-hidden` en body).
- Targets táctiles ≥ 44px.

## 7. SEO, rendimiento y medición
- `<title>`: "Brandon Moreno · Contratos de cumbia en vivo"; meta description con el lema y el número.
- Open Graph + Twitter Card con `img-a.jpeg` (vista previa al compartir por WhatsApp).
- JSON-LD `MusicGroup` / `PerformingGroup` (nombre, teléfono, redes, área: Perú) + `FAQPage`.
- `loading="lazy"` en imágenes bajo el pliegue; videos con `preload="metadata"`; considerar WebP.
- Favicon y `site.webmanifest`.
- Integración opcional Google Analytics 4 / Meta Pixel: evento `generate_lead` al enviar el formulario y `contact` al hacer clic en cualquier enlace de WhatsApp.
- Lighthouse ≥ 90 en Performance, Accesibilidad, SEO.

## 8. Entregables
1. `routes/web.php` → `Route::view('/', 'landing')` + grupo `auth` con `/admin/agenda`.
2. `resources/views/landing.blade.php` (secciones como componentes Blade anónimos en `resources/views/components/landing/*`).
3. Componente Livewire 4 `contact-form`.
4. `app/Mail/NuevaSolicitud.php` + `resources/views/mail/nueva-solicitud.blade.php`.
5. Migraciones + modelos `BookingRequest` y `Show`; componentes Livewire `agenda` y `admin.shows-manager`; seeder con usuario admin.
6. `config/landing.php` con eventos, videos, repertorio, paquetes, FAQ y redes.
7. `resources/css/app.css` con `@import "tailwindcss";` y `@theme`.
8. README con instalación (`composer install`, `npm install`, `php artisan migrate`, `php artisan queue:work`, `npm run build`) y variables `.env` (MAIL_*, WHATSAPP_NUMBER, BOOKING_EMAIL).


## 9. Panel administrativo con Laravel Fortify

Todo el contenido de la landing se administra desde `/admin`. **La landing NO debe tener textos fijos**: cada sección lee de la base de datos (con `Cache::rememberForever` invalidado al guardar).

### 9.1 Autenticación (Fortify)
- `composer require laravel/fortify` → `php artisan fortify:install`.
- `config/fortify.php`: `'prefix' => 'admin'`, `'home' => '/admin'`, `'views' => true`.
- Features activas: `resetPasswords`, `updatePasswords`, `twoFactorAuthentication(['confirm' => true, 'confirmPassword' => true])`. **Sin `registration`** (no hay registro público).
- Vistas Blade propias en `resources/views/auth/`: `login`, `forgot-password`, `reset-password`, `two-factor-challenge`, con el mismo estilo de la marca (tarjeta `bg-panel` centrada sobre `radial-gradient(ellipse at 50% 0%, #2a0d52, #0d0912 60%)`, logo texto, eyebrow "Panel administrativo", campos correo/contraseña, "Recordarme", "¿Olvidaste tu contraseña?", botón dorado "INGRESAR").
- Mensajes en español (publicar `lang/es`).
- Rate limit de login: 5 intentos/minuto por email+IP.
- `DatabaseSeeder` crea el usuario admin desde `.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`).
- Todas las rutas `/admin/*` con middleware `auth`; layout con `<meta name="robots" content="noindex">`.

### 9.2 Layout del panel
- Sidebar fijo de 240px (`#100b17`) con logo, navegación y al pie "Ver la web ↗" + "Cerrar sesión" (POST `logout`).
- En móvil (<820px) el sidebar pasa a barra superior sticky con la navegación en scroll horizontal.
- Ítems: Resumen, Solicitudes (badge dorado con nº de nuevas), Agenda, Repertorio, Paquetes, Multimedia, Preguntas, Ajustes. Ítem activo con fondo `rgba(160,80,255,.22)`.
- Cabecera de cada módulo: eyebrow violeta + título Anton + botón "Publicar cambios" (dorado cuando hay cambios; muestra "Cambios sin publicar").
- Toast verde inferior para confirmaciones ("Cambios publicados en la web", "Presentación creada"…).

### 9.3 Módulos (un componente Livewire por módulo en `App\Livewire\Admin`)

| Módulo | Ruta | Tabla / modelo | Funciones |
|---|---|---|---|
| Resumen | `/admin` | — | Tarjetas: solicitudes nuevas, próxima presentación, presentaciones publicadas; lista de últimas 3 solicitudes |
| Solicitudes | `/admin/solicitudes` | `booking_requests` (+ `status`: nueva/contactado/cerrado) | Listado con nombre, celular, tipo, paquete, fecha, lugar, mensaje, recibido hace; cambiar estado con un clic; botón WhatsApp al cliente; filtro por estado; exportar CSV |
| Agenda | `/admin/agenda` | `shows` | Crear/editar en modal (título, fecha, hora, lugar, ciudad, entradas, link Maps), Publicado/Oculto, eliminar con `wire:confirm`, filtros Próximas/Pasadas/Todas |
| Repertorio | `/admin/repertorio` | `tributes` (artist, order) + `songs` (tribute_id, title, order) | Editar nombre del grupo, agregar/editar/quitar canciones, reordenar (drag con `wire:sort` o flechas), agregar/eliminar tributo |
| Paquetes | `/admin/paquetes` | `packages` (name, duration, description, items JSON, price nullable, is_featured, order) | Editar todos los campos; "Incluye" uno por línea; precio vacío = "Precio a cotizar"; solo uno puede ser destacado ("Más pedido") |
| Multimedia | `/admin/multimedia` | `media` (type video/foto, path, poster, title, section hero/videos/galeria/eventos/live, is_visible, order) | Subida con `WithFileUploads` (MP4 ≤ 50 MB, JPG/PNG/WebP ≤ 5 MB) a `storage/app/public`; generar poster; editar título y sección; visible/oculto; reordenar; eliminar archivo |
| Preguntas | `/admin/preguntas` | `faqs` (question, answer, order) | Editar en línea, agregar, eliminar, reordenar |
| Ajustes | `/admin/ajustes` | `settings` (key, value) + helper `setting('key')` | Portada (texto superior, lema), Contacto (WhatsApp con 51, correo de solicitudes), Live TikTok (día, hora), Redes (TikTok, Instagram, Facebook, YouTube), Auspiciador oficial (nombre, enlace, texto, logo) |

- Cada guardado valida con `#[Validate]`, muestra errores bajo el campo y limpia la caché de la landing.
- Seeders con el contenido actual de la landing (repertorio, paquetes, FAQ, ajustes, multimedia) para que la web salga completa desde el primer deploy.
- Perfil del admin (`/admin/perfil`): cambiar contraseña y activar 2FA (Fortify).
