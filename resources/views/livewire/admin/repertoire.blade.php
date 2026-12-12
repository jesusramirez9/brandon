<div>
    <x-admin.header eyebrow="Tributo a los grandes" title="Repertorio" publishable :dirty="$dirty">
        <button type="button" wire:click="addTribute" class="btn border border-white/15 text-soft hover:border-gold hover:text-gold">+ Agregar tributo</button>
    </x-admin.header>

    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($tributes as $t => $tribute)
            <section wire:key="tribute-{{ $tribute['id'] ?? 'new-'.$t }}" class="card p-5 sm:p-6">
                <div class="flex items-start gap-3">
                    <div class="min-w-0 flex-1">
                        <label class="eyebrow text-gold" for="artist-{{ $t }}">Tributo a</label>
                        <input id="artist-{{ $t }}" type="text" wire:model.blur="tributes.{{ $t }}.artist" placeholder="Nombre del grupo"
                            @class(['field mt-2 font-display text-2xl uppercase', 'field-error' => $errors->has("tributes.$t.artist")])>
                        @error("tributes.$t.artist") <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex flex-col items-end gap-2 pt-6">
                        <x-admin.order-buttons up="moveTribute({{ $t }}, -1)" down="moveTribute({{ $t }}, 1)" :first="$loop->first" :last="$loop->last" />
                        <button type="button" wire:click="removeTribute({{ $t }})" wire:confirm="¿Quitar este tributo y sus canciones?" class="text-xs font-semibold text-danger hover:underline">Eliminar tributo</button>
                    </div>
                </div>

                <ol class="mt-5 space-y-2 border-t border-white/10 pt-5">
                    @foreach ($tribute['songs'] as $s => $song)
                        <li wire:key="song-{{ $t }}-{{ $s }}" class="flex items-start gap-2">
                            <span class="w-7 pt-3 text-sm font-bold text-violet tabular-nums">{{ str_pad($s + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="min-w-0 flex-1">
                                <input type="text" wire:model.blur="tributes.{{ $t }}.songs.{{ $s }}.title" placeholder="Canción" aria-label="Canción {{ $s + 1 }}"
                                    @class(['field min-h-11 py-2', 'field-error' => $errors->has("tributes.$t.songs.$s.title")])>
                                @error("tributes.$t.songs.$s.title") <p class="error-text">{{ $message }}</p> @enderror
                            </div>
                            <x-admin.order-buttons up="moveSong({{ $t }}, {{ $s }}, -1)" down="moveSong({{ $t }}, {{ $s }}, 1)" :first="$loop->first" :last="$loop->last" />
                            <button type="button" wire:click="removeSong({{ $t }}, {{ $s }})" class="flex size-9 items-center justify-center rounded-lg border border-white/10 text-muted hover:border-danger hover:text-danger" aria-label="Quitar canción">×</button>
                        </li>
                    @endforeach
                </ol>
                <button type="button" wire:click="addSong({{ $t }})" class="mt-3 min-h-11 text-sm font-semibold text-gold hover:underline">+ Agregar canción</button>
            </section>
        @endforeach
    </div>

    @if (empty($tributes))
        <div class="card p-10 text-center text-muted">Sin tributos. Agrega el primero.</div>
    @endif
</div>
