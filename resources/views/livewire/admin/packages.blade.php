<div>
    <x-admin.header eyebrow="Elige tu show" title="Paquetes" publishable :dirty="$dirty">
        <button type="button" wire:click="add" class="btn border border-white/15 text-soft hover:border-gold hover:text-gold">+ Agregar paquete</button>
    </x-admin.header>

    <div class="grid gap-4 lg:grid-cols-3">
        @foreach ($packages as $i => $package)
            <section wire:key="package-{{ $package['id'] ?? 'new-'.$i }}" @class(['card flex flex-col gap-4 p-5', 'border-gold' => $featured === $i])>
                <div class="flex items-center justify-between gap-2">
                    <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold">
                        <input type="radio" wire:model.live="featured" value="{{ $i }}" class="size-4 accent-[oklch(0.84_0.15_85)]">
                        <span @class(['text-gold' => $featured === $i])>{{ setting('packages_featured_label') }}</span>
                    </label>
                    <x-admin.order-buttons up="moveUp({{ $i }})" down="moveDown({{ $i }})" :first="$loop->first" :last="$loop->last" />
                </div>

                <x-admin.field label="Nombre" name="packages.{{ $i }}.name">
                    <input id="packages.{{ $i }}.name" type="text" wire:model.blur="packages.{{ $i }}.name" @class(['field', 'field-error' => $errors->has("packages.$i.name")])>
                </x-admin.field>
                <x-admin.field label="Duración" name="packages.{{ $i }}.duration">
                    <input id="packages.{{ $i }}.duration" type="text" wire:model.blur="packages.{{ $i }}.duration" placeholder="Ej. 1 hora" @class(['field', 'field-error' => $errors->has("packages.$i.duration")])>
                </x-admin.field>
                <x-admin.field label="Descripción" name="packages.{{ $i }}.description">
                    <textarea id="packages.{{ $i }}.description" rows="3" wire:model.blur="packages.{{ $i }}.description" @class(['field', 'field-error' => $errors->has("packages.$i.description")])></textarea>
                </x-admin.field>
                <x-admin.field label="Incluye" name="packages.{{ $i }}.items" hint="Uno por línea.">
                    <textarea id="packages.{{ $i }}.items" rows="4" wire:model.blur="packages.{{ $i }}.items" @class(['field', 'field-error' => $errors->has("packages.$i.items")])></textarea>
                </x-admin.field>
                <div class="grid grid-cols-2 gap-3">
                    <x-admin.field label="Precio" name="packages.{{ $i }}.price" hint="Vacío = «{{ setting('packages_price_label') }}»">
                        <input id="packages.{{ $i }}.price" type="text" wire:model.blur="packages.{{ $i }}.price" placeholder="S/ 0" class="field">
                    </x-admin.field>
                    <x-admin.field label="Texto del botón" name="packages.{{ $i }}.cta">
                        <input id="packages.{{ $i }}.cta" type="text" wire:model.blur="packages.{{ $i }}.cta" class="field">
                    </x-admin.field>
                </div>

                <button type="button" wire:click="remove({{ $i }})" wire:confirm="¿Eliminar este paquete?" class="mt-auto min-h-11 self-start text-sm font-semibold text-danger hover:underline">Eliminar paquete</button>
            </section>
        @endforeach
    </div>
</div>
