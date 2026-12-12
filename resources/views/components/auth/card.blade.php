@props(['title'])
<!DOCTYPE html>
<html lang="es">
<head>
    <x-head-meta />
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Panel · {{ setting('artist_name') }}</title>
</head>
<body class="min-h-svh" style="background: radial-gradient(ellipse at 50% 0%, #2a0d52, #0d0912 60%)">
    <main class="flex min-h-svh items-center justify-center px-4 py-12">
        <div class="w-full max-w-[420px]">
            <a href="{{ url('/') }}" class="block text-center font-display text-[28px] uppercase">
                {{ strtok(setting('artist_name'), ' ') }} <span class="text-gold">{{ trim(strstr(setting('artist_name'), ' ')) }}</span>
            </a>
            <div class="card mt-6 rounded-[20px] p-7 sm:p-9">
                <p class="eyebrow text-violet">Panel administrativo</p>
                <h1 class="mt-2 font-display text-[34px] uppercase leading-none">{{ $title }}</h1>

                @if (session('status'))
                    <p class="mt-5 rounded-xl border border-wa/30 bg-wa/10 px-4 py-3 text-sm text-wa" role="status">{{ session('status') }}</p>
                @endif

                <div class="mt-6">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </main>
    @livewireScripts
</body>
</html>
