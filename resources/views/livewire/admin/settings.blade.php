<div>
    <x-admin.header eyebrow="Configuración de la web" title="Ajustes" publishable :dirty="$dirty" />

    <div class="space-y-6">
        @foreach ($groups as $group => $fields)
            <section wire:key="group-{{ $loop->index }}" class="card p-5 sm:p-7">
                <h2 class="font-display text-2xl uppercase">{{ $group }}</h2>
                <div class="mt-5 grid gap-5 md:grid-cols-2">
                    @foreach ($fields as $key => [$label, $type])
                        @php($name = "values.$key")
                        <x-admin.field :label="$label" :name="$name" @class(['md:col-span-2' => in_array($type, ['textarea', 'logo'])])>
                            @if ($type === 'textarea')
                                <textarea id="{{ $name }}" rows="3" wire:model.blur="{{ $name }}" @class(['field', 'field-error' => $errors->has($name)])></textarea>
                            @elseif ($type === 'logo')
                                <div class="flex flex-wrap items-center gap-4">
                                    @if ($uploadLogo)
                                        <span class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm">{{ $uploadLogo->getClientOriginalName() }} (se subirá al publicar)</span>
                                    @elseif ($values['sponsor_logo'])
                                        <img src="{{ asset($values['sponsor_logo']) }}" alt="Logo actual" class="h-12 w-auto rounded bg-white/5 p-2">
                                    @else
                                        <span class="text-sm text-muted">Sin logo: se muestra el nombre en texto.</span>
                                    @endif
                                    <label class="btn cursor-pointer border border-white/15 text-sm text-soft hover:border-gold hover:text-gold">
                                        Subir logo
                                        <input id="{{ $name }}" type="file" wire:model="uploadLogo" accept=".svg,.png,.webp" class="sr-only">
                                    </label>
                                    @if ($uploadLogo || $values['sponsor_logo'])
                                        <button type="button" wire:click="removeLogo" class="text-sm font-semibold text-danger hover:underline">Quitar logo</button>
                                    @endif
                                    <span wire:loading wire:target="uploadLogo" class="text-sm text-muted">Subiendo…</span>
                                </div>
                                @error('uploadLogo') <p class="error-text">{{ $message }}</p> @enderror
                            @else
                                <input id="{{ $name }}" type="{{ $type === 'url' ? 'url' : ($type === 'email' ? 'email' : 'text') }}" wire:model.blur="{{ $name }}" @class(['field', 'field-error' => $errors->has($name)])>
                            @endif
                        </x-admin.field>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</div>
