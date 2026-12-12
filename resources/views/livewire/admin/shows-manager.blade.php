<div>
    <x-admin.header eyebrow="Próximas presentaciones" title="Agenda">
        <button type="button" wire:click="create" class="btn btn-gold">+ Nueva presentación</button>
    </x-admin.header>

    <div class="mb-6 flex flex-wrap gap-2" role="tablist">
        @foreach (['proximas' => 'Próximas', 'pasadas' => 'Pasadas', 'todas' => 'Todas'] as $key => $label)
            <button type="button" wire:click="$set('filter', '{{ $key }}')" role="tab" aria-selected="{{ $filter === $key ? 'true' : 'false' }}"
                @class([
                    'min-h-11 rounded-full px-5 text-sm font-semibold transition',
                    'bg-gold text-[#1a1020]' => $filter === $key,
                    'border border-white/15 text-soft hover:text-white' => $filter !== $key,
                ])>{{ $label }}</button>
        @endforeach
    </div>

    <div class="space-y-3" wire:loading.class="opacity-60">
        @forelse ($shows as $show)
            <article wire:key="show-{{ $show->id }}" class="card flex flex-wrap items-center gap-5 p-5">
                <div class="flex w-16 shrink-0 flex-col items-center rounded-2xl border border-white/10 bg-ink py-2.5">
                    <span class="text-xs font-bold uppercase text-gold">{{ $show->date->locale('es')->translatedFormat('M') }}</span>
                    <span class="font-display text-[30px] leading-none">{{ $show->date->day }}</span>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="font-bold">{{ $show->title }}</h3>
                    <p class="text-sm text-soft">{{ $show->venue }} · {{ $show->city }}</p>
                    <p class="text-sm text-muted">{{ $show->date->locale('es')->translatedFormat('l j \d\e F Y') }} · {{ $show->timeLabel() }}@if ($show->ticket_info) · {{ $show->ticket_info }}@endif</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" wire:click="togglePublished({{ $show->id }})"
                        @class([
                            'min-h-9 rounded-full px-4 text-xs font-bold uppercase tracking-wider',
                            'bg-wa/20 text-wa' => $show->is_published,
                            'bg-white/10 text-muted' => ! $show->is_published,
                        ])>{{ $show->is_published ? 'Publicado' : 'Oculto' }}</button>
                    <button type="button" wire:click="edit({{ $show->id }})" class="min-h-9 rounded-full border border-white/15 px-4 text-sm font-semibold hover:border-gold hover:text-gold">Editar</button>
                    <button type="button" wire:click="delete({{ $show->id }})" wire:confirm="¿Eliminar «{{ $show->title }}»? Esta acción no se puede deshacer."
                        class="min-h-9 rounded-full border border-danger/30 px-4 text-sm font-semibold text-danger hover:bg-danger/10">Eliminar</button>
                </div>
            </article>
        @empty
            <div class="card p-10 text-center text-muted">No hay presentaciones en esta vista.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $shows->links() }}</div>

    {{-- Modal crear / editar --}}
    @if ($modal)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/70 p-0 backdrop-blur-sm sm:items-center sm:p-6"
            x-data @keydown.escape.window="$wire.closeModal()" role="dialog" aria-modal="true" aria-labelledby="show-modal-title">
            <div class="max-h-[92svh] w-full max-w-2xl overflow-y-auto rounded-t-[20px] border border-white/10 bg-panel p-6 sm:rounded-[20px] sm:p-8" @click.outside="$wire.closeModal()">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="show-modal-title" class="font-display text-3xl uppercase">{{ $editingId ? 'Editar presentación' : 'Nueva presentación' }}</h2>
                    <button type="button" wire:click="closeModal" class="flex size-11 items-center justify-center rounded-full border border-white/15 text-xl" aria-label="Cerrar">×</button>
                </div>

                <form wire:submit="save" class="mt-6 grid gap-5 sm:grid-cols-2">
                    <x-admin.field label="Título" name="title" class="sm:col-span-2">
                        <input id="title" type="text" wire:model="title" @class(['field', 'field-error' => $errors->has('title')]) placeholder="Ej. Noche de cumbia" autofocus>
                    </x-admin.field>
                    <x-admin.field label="Fecha" name="date">
                        <input id="date" type="date" wire:model="date" @class(['field', 'field-error' => $errors->has('date')])>
                    </x-admin.field>
                    <x-admin.field label="Hora" name="time">
                        <input id="time" type="time" wire:model="time" @class(['field', 'field-error' => $errors->has('time')])>
                    </x-admin.field>
                    <x-admin.field label="Lugar" name="venue">
                        <input id="venue" type="text" wire:model="venue" @class(['field', 'field-error' => $errors->has('venue')])>
                    </x-admin.field>
                    <x-admin.field label="Ciudad" name="city">
                        <input id="city" type="text" wire:model="city" @class(['field', 'field-error' => $errors->has('city')])>
                    </x-admin.field>
                    <x-admin.field label="Entradas" name="ticket_info" hint="Ej. Entrada libre · Preventa S/ 30">
                        <input id="ticket_info" type="text" wire:model="ticket_info" @class(['field', 'field-error' => $errors->has('ticket_info')])>
                    </x-admin.field>
                    <x-admin.field label="Link de Google Maps" name="maps_url">
                        <input id="maps_url" type="url" wire:model="maps_url" @class(['field', 'field-error' => $errors->has('maps_url')]) placeholder="https://maps.app.goo.gl/…">
                    </x-admin.field>

                    <label class="flex min-h-11 items-center gap-3 sm:col-span-2">
                        <input type="checkbox" wire:model="is_published" class="size-5 rounded accent-[oklch(0.84_0.15_85)]">
                        <span class="font-semibold">Publicar en la web</span>
                    </label>

                    <div class="flex flex-wrap justify-end gap-3 sm:col-span-2">
                        <button type="button" wire:click="closeModal" class="btn border border-white/15 text-soft">Cancelar</button>
                        <button type="submit" class="btn btn-gold" wire:loading.attr="disabled" wire:target="save">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
