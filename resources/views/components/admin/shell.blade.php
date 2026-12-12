@props(['title' => 'Panel'])
@use('App\Models\BookingRequest')
@php
    $newRequests = BookingRequest::where('status', 'nueva')->count();
    $nav = [
        ['admin.dashboard', 'Resumen', null],
        ['admin.requests', 'Solicitudes', $newRequests ?: null],
        ['admin.agenda', 'Agenda', null],
        ['admin.repertoire', 'Repertorio', null],
        ['admin.packages', 'Paquetes', null],
        ['admin.media', 'Multimedia', null],
        ['admin.faqs', 'Preguntas', null],
        ['admin.settings', 'Ajustes', null],
        ['admin.profile', 'Perfil', null],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <x-head-meta />
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Panel · {{ setting('artist_name') }}</title>
</head>
<body class="min-h-svh overflow-x-hidden">
    <div class="admin:flex">
        {{-- Sidebar (desktop) / barra superior sticky (móvil < 820px) --}}
        <aside class="sticky top-0 z-40 border-b border-white/10 bg-sidebar admin:fixed admin:inset-y-0 admin:left-0 admin:flex admin:w-60 admin:flex-col admin:border-b-0 admin:border-r">
            <div class="flex items-center justify-between gap-3 px-4 pt-3 admin:block admin:px-6 admin:pt-7">
                <a href="{{ route('admin.dashboard') }}" class="font-display text-[22px] uppercase leading-none" wire:navigate>
                    {{ strtok(setting('artist_name'), ' ') }} <span class="text-gold">{{ trim(strstr(setting('artist_name'), ' ')) }}</span>
                </a>
                <p class="eyebrow hidden text-[11px] text-violet admin:mt-2 admin:block">Panel administrativo</p>
                <div class="flex items-center gap-2 admin:hidden">
                    <a href="{{ url('/') }}" target="_blank" class="flex min-h-11 items-center px-2 text-sm text-soft">Ver web ↗</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="min-h-11 px-2 text-sm text-soft">Salir</button></form>
                </div>
            </div>

            <nav class="flex gap-1 overflow-x-auto px-3 py-3 [scrollbar-width:none] admin:mt-8 admin:flex-1 admin:flex-col admin:overflow-visible admin:px-3 admin:py-0" aria-label="Panel">
                @foreach ($nav as [$route, $label, $badge])
                    @php($active = request()->routeIs($route))
                    <a href="{{ route($route) }}" wire:navigate @if ($active) aria-current="page" @endif
                        @class([
                            'flex min-h-11 shrink-0 items-center justify-between gap-3 whitespace-nowrap rounded-xl px-4 text-[15px] font-semibold transition',
                            'text-white' => $active,
                            'text-muted hover:bg-white/5 hover:text-white' => ! $active,
                        ])
                        @if ($active) style="background: rgba(160, 80, 255, .22)" @endif>
                        {{ $label }}
                        @if ($badge)
                            <span class="rounded-full bg-gold px-2 py-0.5 text-xs font-bold text-[#1a1020]">{{ $badge }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="hidden space-y-1 border-t border-white/10 p-3 admin:block">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex min-h-11 items-center rounded-xl px-4 text-[15px] font-semibold text-muted hover:bg-white/5 hover:text-white">Ver la web ↗</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center rounded-xl px-4 text-left text-[15px] font-semibold text-muted hover:bg-white/5 hover:text-white">Cerrar sesión</button>
                </form>
            </div>
        </aside>

        <main class="min-w-0 flex-1 px-4 py-8 admin:ml-60 admin:px-10 admin:py-10">
            <div class="mx-auto max-w-[1100px]">
                {{ $slot }}
            </div>
        </main>
    </div>

    {{-- Toast inferior --}}
    <div x-data="{ show: false, message: '', timer: null }"
        x-init="@if (session('toast')) $nextTick(() => { message = @js(session('toast')); show = true; timer = setTimeout(() => show = false, 3200) }) @endif"
        @toast.window="message = $event.detail.message ?? $event.detail[0]?.message ?? ''; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 3200)"
        x-show="show" x-cloak x-transition.opacity
        class="fixed inset-x-0 bottom-6 z-50 flex justify-center px-4" role="status" aria-live="polite">
        <div class="flex items-center gap-3 rounded-full bg-wa px-5 py-3 text-sm font-bold text-[#06240f] shadow-2xl">
            <x-icon.check /> <span x-text="message"></span>
        </div>
    </div>
    @livewireScripts
</body>
</html>
