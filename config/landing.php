<?php

/*
|--------------------------------------------------------------------------
| Contenido por defecto de la landing de Brandon Moreno
|--------------------------------------------------------------------------
|
| La web lee todo su contenido desde la base de datos (administrable en
| /admin). Este archivo es la fuente de los seeders y el valor por defecto
| de cada ajuste cuando aún no existe en la tabla `settings`.
|
*/

return [

    'cache_key' => 'landing.content',

    /*
    | Navegación (header). `mobile` indica si aparece en el panel móvil.
    */
    'nav' => [
        ['label' => 'Eventos', 'href' => '#eventos', 'desktop' => true, 'mobile' => true],
        ['label' => 'Videos', 'href' => '#videos', 'desktop' => true, 'mobile' => true],
        ['label' => 'Repertorio', 'href' => '#repertorio', 'desktop' => true, 'mobile' => true],
        ['label' => 'Agenda', 'href' => '#agenda', 'desktop' => true, 'mobile' => false],
        ['label' => 'Paquetes', 'href' => '#paquetes', 'desktop' => true, 'mobile' => true],
        ['label' => 'Preguntas', 'href' => '#faq', 'desktop' => false, 'mobile' => true],
    ],

    /*
    | Opciones del formulario de contacto.
    */
    'event_types' => ['Cumpleaños', 'Bautizo', 'Matrimonio', 'Evento privado', 'Ceremonia', 'Otro'],

    'package_fallback' => 'No sé aún',

    /*
    | Ajustes (tabla `settings`). Clave => valor por defecto.
    */
    'settings' => [
        // Portada / SEO
        'artist_name' => 'Brandon Moreno',
        'hero_eyebrow' => 'Contratos · Cumbia en vivo',
        'tagline' => 'Amenizamos todo tipo de eventos: cumpleaños, bautizos, matrimonios, eventos privados, entre otros.',
        'hero_cta_quote' => 'Cotizar mi evento',
        'seo_title' => 'Brandon Moreno · Contratos de cumbia en vivo',
        'seo_description' => 'Amenizamos todo tipo de eventos: cumpleaños, bautizos, matrimonios, eventos privados, entre otros. Contratos y WhatsApp: 912 144 739.',

        // Contacto
        'whatsapp' => env('WHATSAPP_NUMBER', '51912144739'),
        'booking_email' => env('BOOKING_EMAIL', ''),
        'wa_float_message' => 'Hola Brandon, quiero información para contratar el show.',
        'wa_confirm_message' => 'Hola Brandon, quiero cotizar un show para mi {tipo} el {fecha} en {lugar}. Soy {nombre}.',

        // Live TikTok
        'live_eyebrow' => 'Live en TikTok',
        'live_day' => 'viernes',
        'live_time' => '4 PM',
        'live_text' => 'Conéctate al live y escucha el repertorio antes de contratar.',

        // Redes
        'social_handle' => '@brandonmorenooficial',
        'tiktok_url' => 'https://www.tiktok.com/@brandonmorenooficial',
        'instagram_url' => 'https://www.instagram.com/brandonmorenooficial',
        'facebook_url' => 'https://www.facebook.com/brandonmorenooficial',
        'youtube_url' => 'https://www.youtube.com/@brandonmorenooficial',

        // Auspiciador oficial
        'sponsor_eyebrow' => 'Auspiciador oficial',
        'sponsor_name' => 'Trepstom.com',
        'sponsor_url' => 'https://trepstom.com',
        'sponsor_text' => 'Esta web es una colaboración entre Brandon Moreno y Trepstom.com.',
        'sponsor_logo' => '',

        // Sección Eventos
        'events_eyebrow' => 'Para cada celebración',
        'events_title' => 'Tu fiesta, en cumbia',
        'events_text' => 'Show en vivo con orquesta completa: voces, teclado, acordeón y baile. Llevamos la energía de la televisión a tu evento, en Lima y provincias.',
        'events_list' => "Cumpleaños | Sorpresas y serenatas\nBautizos | Celebración familiar\nMatrimonios | Fiesta y hora loca\nEventos privados | Empresas y aniversarios\nCeremonias | Promociones y graduaciones\nFiestas | Y todo tipo de evento",

        // Sección Videos
        'videos_eyebrow' => 'Míralo en vivo',
        'videos_title' => 'Así suena tu evento',
        'videos_note' => 'Toca cualquier video para activar el sonido.',

        // Sección Repertorio
        'repertoire_eyebrow' => 'Repertorio',
        'repertoire_title' => 'Tributo a los grandes de la cumbia',
        'repertoire_note' => 'Los clásicos que todos bailan, interpretados en vivo. ¿Tienes una canción favorita? Pídela al reservar.',

        // Sección Agenda
        'agenda_eyebrow' => 'Agenda',
        'agenda_title' => 'Próximas presentaciones',
        'agenda_note' => 'Encuéntranos en vivo. Las fechas libres se pueden reservar para tu evento.',
        'agenda_empty' => 'Sin presentaciones este mes. Todas las fechas están disponibles para tu evento.',

        // Sección Paquetes
        'packages_eyebrow' => 'Paquetes',
        'packages_title' => 'Elige tu show',
        'packages_price_label' => 'Precio a cotizar',
        'packages_featured_label' => 'Más pedido',

        // Sección FAQ
        'faq_eyebrow' => 'Preguntas frecuentes',
        'faq_title' => 'Antes de reservar',

        // Sección Contacto
        'contact_eyebrow' => 'Booking',
        'contact_title' => 'Reserva tu fecha',
        'contact_text' => 'Cuéntanos de tu evento y te enviamos una cotización. Para una respuesta inmediata, escríbenos por WhatsApp.',
    ],

    /*
    | Grupos del módulo Ajustes del panel: clave => [etiqueta, tipo].
    */
    'settings_groups' => [
        'Portada' => [
            'artist_name' => ['Nombre artístico', 'text'],
            'hero_eyebrow' => ['Texto superior', 'text'],
            'tagline' => ['Lema', 'textarea'],
            'hero_cta_quote' => ['Botón secundario', 'text'],
            'seo_title' => ['Título SEO (pestaña del navegador)', 'text'],
            'seo_description' => ['Descripción SEO', 'textarea'],
        ],
        'Contacto' => [
            'whatsapp' => ['WhatsApp (con 51)', 'text'],
            'booking_email' => ['Correo de solicitudes', 'email'],
            'wa_float_message' => ['Mensaje del botón flotante', 'text'],
            'wa_confirm_message' => ['Mensaje de confirmación ({tipo}, {fecha}, {lugar}, {nombre})', 'textarea'],
            'contact_eyebrow' => ['Contacto · eyebrow', 'text'],
            'contact_title' => ['Contacto · título', 'text'],
            'contact_text' => ['Contacto · texto', 'textarea'],
        ],
        'Live TikTok' => [
            'live_eyebrow' => ['Eyebrow', 'text'],
            'live_day' => ['Día (ej. viernes)', 'text'],
            'live_time' => ['Hora (ej. 4 PM)', 'text'],
            'live_text' => ['Texto', 'textarea'],
        ],
        'Redes' => [
            'social_handle' => ['Usuario', 'text'],
            'tiktok_url' => ['TikTok', 'url'],
            'instagram_url' => ['Instagram', 'url'],
            'facebook_url' => ['Facebook', 'url'],
            'youtube_url' => ['YouTube', 'url'],
        ],
        'Auspiciador oficial' => [
            'sponsor_eyebrow' => ['Eyebrow', 'text'],
            'sponsor_name' => ['Nombre', 'text'],
            'sponsor_url' => ['Enlace', 'url'],
            'sponsor_text' => ['Texto', 'textarea'],
            'sponsor_logo' => ['Logo (SVG/PNG)', 'logo'],
        ],
        'Textos de secciones' => [
            'events_eyebrow' => ['Eventos · eyebrow', 'text'],
            'events_title' => ['Eventos · título', 'text'],
            'events_text' => ['Eventos · párrafo', 'textarea'],
            'events_list' => ['Eventos · tipos (uno por línea: Nombre | Detalle)', 'textarea'],
            'videos_eyebrow' => ['Videos · eyebrow', 'text'],
            'videos_title' => ['Videos · título', 'text'],
            'videos_note' => ['Videos · nota', 'text'],
            'repertoire_eyebrow' => ['Repertorio · eyebrow', 'text'],
            'repertoire_title' => ['Repertorio · título', 'text'],
            'repertoire_note' => ['Repertorio · nota', 'textarea'],
            'agenda_eyebrow' => ['Agenda · eyebrow', 'text'],
            'agenda_title' => ['Agenda · título', 'text'],
            'agenda_note' => ['Agenda · nota', 'textarea'],
            'agenda_empty' => ['Agenda · mes sin presentaciones', 'textarea'],
            'packages_eyebrow' => ['Paquetes · eyebrow', 'text'],
            'packages_title' => ['Paquetes · título', 'text'],
            'packages_price_label' => ['Paquetes · texto sin precio', 'text'],
            'packages_featured_label' => ['Paquetes · etiqueta del destacado', 'text'],
            'faq_eyebrow' => ['Preguntas · eyebrow', 'text'],
            'faq_title' => ['Preguntas · título', 'text'],
        ],
    ],

    /*
    | Multimedia inicial (archivos en public/media/).
    */
    'media' => [
        ['type' => 'video', 'path' => 'media/video-1.mp4', 'poster' => 'media/img-c.jpeg', 'title' => 'Show en vivo', 'section' => 'hero'],
        ['type' => 'video', 'path' => 'media/video-1.mp4', 'poster' => 'media/img-b.jpeg', 'title' => 'Show en vivo', 'section' => 'videos'],
        ['type' => 'video', 'path' => 'media/video-2.mp4', 'poster' => 'media/img-c.jpeg', 'title' => 'Orquesta completa', 'section' => 'videos'],
        ['type' => 'video', 'path' => 'media/video-3.mp4', 'poster' => 'media/img-d.jpeg', 'title' => 'En televisión', 'section' => 'videos'],
        ['type' => 'video', 'path' => 'media/video-4.mp4', 'poster' => 'media/img-e.jpeg', 'title' => 'Pura cumbia', 'section' => 'videos'],
        ['type' => 'foto', 'path' => 'media/img-a.jpeg', 'poster' => null, 'title' => 'Afiche Contratos Brandon Moreno', 'section' => 'eventos'],
        ['type' => 'foto', 'path' => 'media/img-e.jpeg', 'poster' => null, 'title' => 'Brandon Moreno y su orquesta en escenario', 'section' => 'galeria'],
        ['type' => 'foto', 'path' => 'media/img-f.jpeg', 'poster' => null, 'title' => 'Brandon Moreno, ..en cumbia?', 'section' => 'galeria'],
        ['type' => 'foto', 'path' => 'media/img-d.jpeg', 'poster' => null, 'title' => 'Orquesta en vivo', 'section' => 'galeria'],
        ['type' => 'foto', 'path' => 'media/img-g.jpeg', 'poster' => null, 'title' => 'Todos los viernes LIVE TikTok 4PM', 'section' => 'live'],
    ],

    'media_sections' => [
        'hero' => 'Portada (video de fondo)',
        'videos' => 'Videos',
        'galeria' => 'Galería',
        'eventos' => 'Eventos (afiche)',
        'live' => 'Live TikTok',
    ],

    /*
    | Repertorio inicial.
    */
    'repertoire' => [
        'Grupo Néctar' => ['El arbolito', 'La culebrita', 'Mix Néctar'],
        'Grupo Guinda' => ['Mi primer amor', 'Sé que te amaré', 'Mi gran amor'],
        'Chacalón Jr.' => ['Soy muchacho provinciano', 'Viento', 'Mix Chacalón'],
        'La Única Tropical' => ['Partido en dos', 'Cuál adiós', 'Mi gran amor'],
    ],

    /*
    | Paquetes iniciales.
    */
    'packages' => [
        [
            'name' => 'Serenata',
            'duration' => '30 min',
            'description' => 'Brandon Moreno con pistas. Ideal para sorpresas de cumpleaños y aniversarios.',
            'items' => ['Voz en vivo', 'Sonido incluido', '6 a 8 canciones'],
            'cta' => 'Cotizar serenata',
            'is_featured' => false,
        ],
        [
            'name' => 'Show completo',
            'duration' => '1 hora',
            'description' => 'Orquesta en vivo con voces, teclado, acordeón y bailarina.',
            'items' => ['Orquesta completa', 'Repertorio a elección', 'Hora loca cumbiera'],
            'cta' => 'Cotizar show',
            'is_featured' => true,
        ],
        [
            'name' => 'Evento a medida',
            'duration' => '2 h o más',
            'description' => 'Para matrimonios, empresas y eventos grandes. Armamos el show según tu evento.',
            'items' => ['Orquesta completa', 'Sonido e iluminación', 'Coordinación del evento'],
            'cta' => 'Cotizar a medida',
            'is_featured' => false,
        ],
    ],

    /*
    | Preguntas frecuentes iniciales.
    */
    'faqs' => [
        ['¿En qué zonas se presentan?', 'En toda Lima y provincias. Para eventos fuera de Lima se coordina movilidad y viáticos.'],
        ['¿Cuánto dura el show?', 'Desde 30 minutos (serenata) hasta 2 horas o más. Lo definimos según tu evento.'],
        ['¿Llevan sonido propio?', 'Sí. Todos los paquetes incluyen sonido; la iluminación se incluye en eventos a medida.'],
        ['¿Cómo separo la fecha?', 'Escríbenos por WhatsApp o llena el formulario. La fecha queda separada con un adelanto.'],
        ['¿Puedo pedir canciones?', 'Claro. Envíanos tu lista al reservar y la incluimos en el repertorio.'],
    ],

];
