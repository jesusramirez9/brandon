@use('App\Support\Landing')
@php
    $title = setting('seo_title');
    $description = setting('seo_description');
    $ogImage = asset('media/img-a.jpeg');
@endphp
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <x-head-meta />
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url('/') }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:site_name" content="{{ setting('artist_name') }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1230">
    <meta property="og:image:height" content="1278">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @if ($hero = Landing::media('hero')->first())
        <link rel="preload" as="image" href="{{ $hero->posterUrl() ?? $hero->url() }}" fetchpriority="high">
    @endif

    <x-landing.schema />
    <x-landing.analytics />
</head>
<body class="overflow-x-hidden">
    <a href="#contacto" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-gold focus:px-4 focus:py-2 focus:text-[#1a1020]">Ir al formulario de contratación</a>

    <x-landing.header />

    <main>
        <x-landing.hero />
        <x-landing.events />
        <x-landing.videos />
        <x-landing.repertoire />
        <x-landing.gallery />
        <x-landing.live />
        <x-landing.agenda />
        <x-landing.packages />
        <x-landing.faq />
        <x-landing.contact />
        <x-landing.sponsor />
    </main>

    <x-landing.footer />
    <x-landing.whatsapp-float />
</body>
</html>
