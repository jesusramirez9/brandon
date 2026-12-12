@use('App\Support\Landing')
@php
    $hero = Landing::media('hero')->first();
    [$first, $last] = array_pad(explode(' ', setting('artist_name', 'Brandon Moreno'), 2), 2, '');
@endphp

<section id="inicio" class="relative flex min-h-svh items-end overflow-hidden">
    @if ($hero?->isVideo())
        <video class="absolute inset-0 size-full object-cover" autoplay muted loop playsinline preload="metadata"
            @if ($hero->poster) poster="{{ $hero->posterUrl() }}" @endif aria-hidden="true">
            <source src="{{ $hero->url() }}" type="video/mp4">
        </video>
    @elseif ($hero)
        <img src="{{ $hero->url() }}" alt="" class="absolute inset-0 size-full object-cover" fetchpriority="high">
    @endif

    <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(13,9,18,.35) 0%, rgba(13,9,18,.2) 35%, rgba(40,12,70,.75) 70%, #0d0912 100%)"></div>

    <div class="container-site relative z-10 pb-14 pt-32 sm:pb-20">
        <p class="eyebrow flex items-center gap-2.5 text-gold">
            <span class="size-2 rounded-full bg-gold" aria-hidden="true"></span>
            {{ setting('hero_eyebrow') }}
        </p>

        <h1 class="mt-4 font-display uppercase leading-[.88]" style="font-size: clamp(64px, 13vw, 184px); text-shadow: 0 8px 48px rgba(160, 80, 255, .55)">
            {{ $first }}@if ($last)<br>{{ $last }}@endif
        </h1>

        <p class="mt-6 max-w-xl text-[17px] leading-relaxed text-soft sm:text-lg">{{ setting('tagline') }}</p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ Landing::whatsappUrl(setting('wa_float_message')) }}" target="_blank" rel="noopener" data-track="hero" class="btn btn-wa">
                <x-icon.whatsapp />
                WhatsApp {{ Landing::whatsappDisplay() }}
            </a>
            <a href="#contacto" class="btn btn-outline">{{ setting('hero_cta_quote') }}</a>
        </div>
    </div>
</section>
