<div>
    <x-admin.header eyebrow="Panel administrativo" title="Resumen" />

    <div class="grid gap-4 md:grid-cols-3">
        <a href="{{ route('admin.requests', ['estado' => 'nueva']) }}" wire:navigate class="card block p-6 transition hover:border-gold">
            <p class="eyebrow text-gold">Solicitudes nuevas</p>
            <p class="mt-3 font-display text-[56px] leading-none">{{ $newRequests }}</p>
            <p class="mt-2 text-sm text-muted">{{ $totalRequests }} en total</p>
        </a>
        <a href="{{ route('admin.agenda') }}" wire:navigate class="card block p-6 transition hover:border-gold">
            <p class="eyebrow text-violet">Próxima presentación</p>
            @if ($nextShow)
                <p class="mt-3 font-display text-[32px] uppercase leading-none">{{ $nextShow->date->locale('es')->translatedFormat('D j M') }}</p>
                <p class="mt-2 truncate text-sm text-soft">{{ $nextShow->title }} · {{ $nextShow->city }}</p>
            @else
                <p class="mt-3 font-display text-[32px] uppercase leading-none text-muted">Sin fechas</p>
                <p class="mt-2 text-sm text-muted">Agrega una presentación</p>
            @endif
        </a>
        <a href="{{ route('admin.agenda') }}" wire:navigate class="card block p-6 transition hover:border-gold">
            <p class="eyebrow text-gold">Presentaciones publicadas</p>
            <p class="mt-3 font-display text-[56px] leading-none">{{ $publishedShows }}</p>
            <p class="mt-2 text-sm text-muted">Próximas, visibles en la web</p>
        </a>
    </div>

    <div class="card mt-6 p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-display text-2xl uppercase">Últimas solicitudes</h2>
            <a href="{{ route('admin.requests') }}" wire:navigate class="text-sm font-semibold text-gold hover:underline">Ver todas</a>
        </div>

        <ul class="mt-4 divide-y divide-white/10">
            @forelse ($latest as $request)
                <li wire:key="latest-{{ $request->id }}" class="flex flex-wrap items-center justify-between gap-3 py-4">
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $request->name }} <span class="text-muted">· {{ $request->event_type }} · {{ $request->package }}</span></p>
                        <p class="mt-0.5 text-sm text-muted">{{ $request->phoneFormatted() }} · {{ $request->created_at->locale('es')->diffForHumans() }}</p>
                    </div>
                    <x-admin.status-badge :status="$request->status" />
                </li>
            @empty
                <li class="py-6 text-sm text-muted">Aún no hay solicitudes.</li>
            @endforelse
        </ul>
    </div>
</div>
