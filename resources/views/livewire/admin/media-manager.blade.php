<div x-data="{
        busy: null,
        async generatePoster(id, src) {
            this.busy = id;
            try {
                const video = document.createElement('video');
                video.muted = true;
                video.playsInline = true;
                video.preload = 'auto';
                video.src = src;
                await new Promise((resolve, reject) => {
                    video.addEventListener('loadeddata', resolve, { once: true });
                    video.addEventListener('error', reject, { once: true });
                });
                video.currentTime = Math.min(1, (video.duration || 2) / 2);
                await new Promise((resolve) => video.addEventListener('seeked', resolve, { once: true }));
                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.82));
                this.uploadPoster(id, new File([blob], 'poster-' + id + '.jpg', { type: 'image/jpeg' }));
            } catch (e) {
                this.busy = null;
                alert('No se pudo leer el video para generar el poster. Sube una imagen manualmente.');
            }
        },
        uploadPoster(id, file) {
            if (!file) return;
            this.busy = id;
            $wire.upload('posterFile', file,
                () => $wire.savePoster(id).finally(() => this.busy = null),
                () => { this.busy = null; alert('Error al subir el poster.'); });
        },
    }">
    <x-admin.header eyebrow="Videos y fotos" title="Multimedia" publishable :dirty="$dirty" />

    {{-- Subida --}}
    <form wire:submit="saveUpload" class="card mb-6 grid gap-4 p-5 sm:p-6 md:grid-cols-[1.4fr_1fr_1fr_auto] md:items-end">
        <x-admin.field label="Archivo (MP4 ≤ 50 MB · JPG/PNG/WebP ≤ 5 MB)" name="upload">
            <input id="upload" type="file" wire:model="upload" accept="video/mp4,image/jpeg,image/png,image/webp"
                class="field file:mr-3 file:rounded-full file:border-0 file:bg-white/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-white">
            <div wire:loading wire:target="upload" class="mt-1 text-xs text-muted">Cargando archivo…</div>
        </x-admin.field>
        <x-admin.field label="Título" name="uploadTitle">
            <input id="uploadTitle" type="text" wire:model="uploadTitle" class="field" placeholder="Opcional">
        </x-admin.field>
        <x-admin.field label="Sección" name="uploadSection">
            <select id="uploadSection" wire:model="uploadSection" class="field">
                @foreach ($sections as $key => $label)
                    <option value="{{ $key }}" class="bg-panel">{{ $label }}</option>
                @endforeach
            </select>
        </x-admin.field>
        <button type="submit" class="btn btn-gold" wire:loading.attr="disabled" wire:target="upload,saveUpload">
            <span wire:loading.remove wire:target="saveUpload">Subir</span>
            <span wire:loading wire:target="saveUpload">Subiendo…</span>
        </button>
    </form>

    {{-- Filtro por sección --}}
    <div class="mb-6 flex gap-2 overflow-x-auto pb-1">
        @foreach (['todas' => 'Todas'] + $sections as $key => $label)
            <button type="button" wire:click="$set('section', '{{ $key }}')"
                @class([
                    'min-h-11 shrink-0 rounded-full px-5 text-sm font-semibold transition',
                    'bg-gold text-[#1a1020]' => $section === $key,
                    'border border-white/15 text-soft hover:text-white' => $section !== $key,
                ])>{{ $label }}</button>
        @endforeach
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($media as $item)
            <article wire:key="media-{{ $item->id }}" @class(['card flex flex-col overflow-hidden', 'opacity-60' => ! $item->is_visible])>
                <div class="relative aspect-video bg-ink">
                    @if ($item->isVideo())
                        <video src="{{ $item->url() }}" @if ($item->poster) poster="{{ $item->posterUrl() }}" @endif preload="none" muted playsinline controls class="size-full object-contain"></video>
                    @else
                        <img src="{{ $item->url() }}" alt="{{ $item->title }}" loading="lazy" class="size-full object-contain">
                    @endif
                    <span class="absolute left-3 top-3 rounded-full bg-ink/80 px-3 py-1 text-xs font-bold uppercase tracking-wider">{{ $item->isVideo() ? 'Video' : 'Foto' }}</span>
                </div>

                <div class="flex flex-1 flex-col gap-3 p-4">
                    <input type="text" wire:model.blur="items.{{ $item->id }}.title" placeholder="Título" aria-label="Título" class="field min-h-11 py-2">
                    <select wire:model.live="items.{{ $item->id }}.section" aria-label="Sección" class="field min-h-11 py-2">
                        @foreach ($sections as $key => $label)
                            <option value="{{ $key }}" class="bg-panel">{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="truncate text-xs text-muted" title="{{ $item->path }}">{{ $item->path }}</p>

                    @if ($item->isVideo())
                        <div class="flex flex-wrap items-center gap-2 text-sm">
                            @if ($item->poster)
                                <img src="{{ $item->posterUrl() }}" alt="Poster" class="h-10 w-7 rounded object-cover">
                            @endif
                            <button type="button" @click="generatePoster({{ $item->id }}, @js($item->url()))" :disabled="busy !== null"
                                class="min-h-9 rounded-full border border-white/15 px-3 font-semibold hover:border-gold hover:text-gold disabled:opacity-40">
                                <span x-show="busy !== {{ $item->id }}">Generar poster</span>
                                <span x-show="busy === {{ $item->id }}" x-cloak>Generando…</span>
                            </button>
                            <label class="min-h-9 cursor-pointer content-center rounded-full border border-white/15 px-3 font-semibold hover:border-gold hover:text-gold">
                                Subir poster
                                <input type="file" accept="image/*" class="sr-only" @change="uploadPoster({{ $item->id }}, $event.target.files[0]); $event.target.value = ''">
                            </label>
                        </div>
                    @endif

                    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-white/10 pt-3">
                        <button type="button" wire:click="toggleVisible({{ $item->id }})"
                            @class([
                                'min-h-9 rounded-full px-4 text-xs font-bold uppercase tracking-wider',
                                'bg-wa/20 text-wa' => $item->is_visible,
                                'bg-white/10 text-muted' => ! $item->is_visible,
                            ])>{{ $item->is_visible ? 'Visible' : 'Oculto' }}</button>
                        <div class="flex items-center gap-2">
                            <x-admin.order-buttons up="moveItem({{ $item->id }}, -1)" down="moveItem({{ $item->id }}, 1)" />
                            <button type="button" wire:click="delete({{ $item->id }})" wire:confirm="¿Eliminar este archivo de la web?"
                                class="min-h-9 rounded-full border border-danger/30 px-3 text-xs font-semibold text-danger hover:bg-danger/10">Eliminar</button>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="card p-10 text-center text-muted sm:col-span-2 lg:col-span-3">No hay archivos en esta sección.</div>
        @endforelse
    </div>
    @error('posterFile') <p class="error-text mt-4">{{ $message }}</p> @enderror
</div>
