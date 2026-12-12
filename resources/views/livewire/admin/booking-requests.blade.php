<div>
    <x-admin.header eyebrow="Booking" title="Solicitudes">
        <a href="{{ route('admin.requests.export', ['estado' => $status]) }}" class="btn border border-white/15 text-soft hover:border-gold hover:text-gold">Exportar CSV</a>
    </x-admin.header>

    <div class="mb-6 flex flex-wrap gap-2" role="tablist">
        @foreach (['todas' => 'Todas'] + \App\Models\BookingRequest::STATUSES as $key => $label)
            <button type="button" wire:click="$set('status', '{{ $key }}')" role="tab" aria-selected="{{ $status === $key ? 'true' : 'false' }}"
                @class([
                    'min-h-11 rounded-full px-5 text-sm font-semibold transition',
                    'bg-gold text-[#1a1020]' => $status === $key,
                    'border border-white/15 text-soft hover:text-white' => $status !== $key,
                ])>
                {{ $label }}
                <span class="ml-1 opacity-70">{{ $key === 'todas' ? $counts->sum() : ($counts[$key] ?? 0) }}</span>
            </button>
        @endforeach
    </div>

    <div class="space-y-3" wire:loading.class="opacity-60">
        @forelse ($requests as $request)
            <article wire:key="request-{{ $request->id }}" class="card p-5 sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold">{{ $request->name }}</h3>
                        <p class="mt-0.5 text-sm text-muted">Recibido {{ $request->created_at->locale('es')->diffForHumans() }}</p>
                    </div>
                    <a href="{{ $request->whatsappUrl('Hola '.$request->name.', te escribimos de parte de '.setting('artist_name').' por tu solicitud de cotización.') }}" target="_blank" rel="noopener" class="btn btn-wa px-4 py-2 text-sm">
                        <x-icon.whatsapp class="size-4" /> {{ $request->phoneFormatted() }}
                    </a>
                </div>

                <dl class="mt-4 grid gap-x-6 gap-y-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
                    <div><dt class="text-muted">Tipo</dt><dd class="font-semibold">{{ $request->event_type }}</dd></div>
                    <div><dt class="text-muted">Paquete</dt><dd class="font-semibold">{{ $request->package }}</dd></div>
                    <div><dt class="text-muted">Fecha</dt><dd class="font-semibold">{{ $request->event_date?->locale('es')->translatedFormat('D j M Y') ?? 'Por definir' }}</dd></div>
                    <div><dt class="text-muted">Lugar</dt><dd class="font-semibold">{{ $request->location ?? '—' }}</dd></div>
                </dl>

                @if ($request->message)
                    <p class="mt-4 whitespace-pre-line rounded-xl bg-white/[.03] p-4 text-sm text-soft">{{ $request->message }}</p>
                @endif

                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-white/10 pt-4">
                    <span class="mr-1 text-xs font-semibold uppercase tracking-wider text-muted">Estado</span>
                    @foreach (\App\Models\BookingRequest::STATUSES as $key => $label)
                        <button type="button" wire:click="setStatus({{ $request->id }}, '{{ $key }}')"
                            @class([
                                'min-h-9 rounded-full px-4 text-xs font-bold uppercase tracking-wider transition',
                                'bg-gold text-[#1a1020]' => $request->status === $key && $key === 'nueva',
                                'bg-violet/30 text-white' => $request->status === $key && $key === 'contactado',
                                'bg-white/20 text-white' => $request->status === $key && $key === 'cerrado',
                                'border border-white/10 text-muted hover:text-white' => $request->status !== $key,
                            ])>{{ $label }}</button>
                    @endforeach
                </div>
            </article>
        @empty
            <div class="card p-10 text-center text-muted">No hay solicitudes con este estado.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $requests->links() }}</div>
</div>
