@php
    [$first, $last] = array_pad(explode(' ', setting('artist_name', 'Brandon Moreno'), 2), 2, '');
    $nav = config('landing.nav');
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false"
    class="fixed inset-x-0 top-0 z-50 bg-linear-to-b from-ink/90 to-transparent">
    <div class="container-site flex h-[72px] items-center justify-between gap-4">
        <a href="#inicio" class="font-display text-[22px] uppercase tracking-wide" aria-label="{{ setting('artist_name') }} — inicio">
            <span class="text-white">{{ $first }}</span> <span class="text-gold">{{ $last }}</span>
        </a>

        <nav class="hidden items-center gap-1 sm:flex" aria-label="Principal">
            @foreach ($nav as $item)
                @if ($item['desktop'])
                    <a href="{{ $item['href'] }}" class="flex min-h-11 items-center px-2.5 text-sm font-semibold text-soft transition hover:text-white lg:px-3">{{ $item['label'] }}</a>
                @endif
            @endforeach
            <a href="#contacto" class="btn btn-gold ml-2 px-5 py-2">Contratar</a>
        </nav>

        <button type="button" class="flex size-11 items-center justify-center rounded-full border border-white/15 bg-ink/60 sm:hidden"
            @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Abrir menú">
            <svg x-show="!open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" /></svg>
            <svg x-show="open" x-cloak class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
    </div>

    <div id="mobile-menu" x-show="open" x-cloak x-transition.opacity.duration.150ms class="sm:hidden">
        <nav class="container-site pb-4" aria-label="Menú móvil">
            <div class="card flex flex-col overflow-hidden bg-panel/95 p-2 backdrop-blur">
                @foreach ($nav as $item)
                    @if ($item['mobile'])
                        <a href="{{ $item['href'] }}" @click="open = false" class="flex min-h-12 items-center rounded-xl px-4 text-[16px] font-semibold text-soft hover:bg-white/5 hover:text-white">{{ $item['label'] }}</a>
                    @endif
                @endforeach
                <a href="#contacto" @click="open = false" class="btn btn-gold m-2">Contratar</a>
            </div>
        </nav>
    </div>
</header>
