<div class="card relative p-6 sm:p-8">
    @if ($sent)
        <div class="flex flex-col items-center py-8 text-center" role="status">
            <span class="flex size-20 items-center justify-center rounded-full bg-gold text-[#1a1020]">
                <x-icon.check class="size-10" />
            </span>
            <h3 class="mt-6 font-display text-[40px] uppercase leading-none">¡Solicitud enviada!</h3>
            <p class="mt-4 max-w-sm text-[17px] text-soft">Gracias, {{ $result['nombre'] }}. Te contactaremos pronto al {{ $result['celular'] }}.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ $result['whatsapp'] }}" target="_blank" rel="noopener" data-track="confirmacion" class="btn btn-wa">
                    <x-icon.whatsapp /> Confirmar por WhatsApp
                </a>
                <button type="button" wire:click="sendAnother" class="btn btn-outline">Enviar otra</button>
            </div>
        </div>
    @else
        <form wire:submit="submit" novalidate class="grid gap-5 sm:grid-cols-2">
            {{-- Honeypot --}}
            <div class="absolute -left-[9999px] size-px overflow-hidden" aria-hidden="true">
                <label for="cf-website">Sitio web</label>
                <input id="cf-website" type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>

            <div>
                <label for="cf-nombre" class="label">Nombre</label>
                <input id="cf-nombre" type="text" wire:model.blur="nombre" autocomplete="name" maxlength="80"
                    @class(['field', 'field-error' => $errors->has('nombre')]) @error('nombre') aria-invalid="true" aria-describedby="cf-nombre-error" @enderror>
                @error('nombre') <p id="cf-nombre-error" class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cf-celular" class="label">Celular</label>
                <input id="cf-celular" type="tel" inputmode="numeric" wire:model.blur="celular" autocomplete="tel-national" placeholder="9XX XXX XXX" maxlength="13"
                    @class(['field', 'field-error' => $errors->has('celular')]) @error('celular') aria-invalid="true" aria-describedby="cf-celular-error" @enderror>
                @error('celular') <p id="cf-celular-error" class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cf-fecha" class="label">Fecha del evento</label>
                <input id="cf-fecha" type="date" wire:model="fecha" min="{{ $today }}"
                    @class(['field', 'field-error' => $errors->has('fecha')]) @error('fecha') aria-invalid="true" @enderror>
                @error('fecha') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cf-tipo" class="label">Tipo de evento</label>
                <select id="cf-tipo" wire:model="tipo" @class(['field', 'field-error' => $errors->has('tipo')]) @error('tipo') aria-invalid="true" @enderror>
                    <option value="" class="bg-panel">Selecciona…</option>
                    @foreach ($eventTypes as $type)
                        <option value="{{ $type }}" class="bg-panel">{{ $type }}</option>
                    @endforeach
                </select>
                @error('tipo') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cf-paquete" class="label">Paquete</label>
                <select id="cf-paquete" wire:model="paquete" @class(['field', 'field-error' => $errors->has('paquete')]) @error('paquete') aria-invalid="true" @enderror>
                    <option value="" class="bg-panel">Selecciona…</option>
                    @foreach ($packageOptions as $option)
                        <option value="{{ $option }}" class="bg-panel">{{ $option }}</option>
                    @endforeach
                </select>
                @error('paquete') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="cf-lugar" class="label">Distrito / ciudad</label>
                <input id="cf-lugar" type="text" wire:model="lugar" autocomplete="address-level2" maxlength="120"
                    @class(['field', 'field-error' => $errors->has('lugar')])>
                @error('lugar') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="cf-mensaje" class="label">Mensaje</label>
                <textarea id="cf-mensaje" wire:model="mensaje" rows="4" maxlength="1000" placeholder="Número de invitados, horario, detalles…"
                    @class(['field resize-y', 'field-error' => $errors->has('mensaje')])></textarea>
                @error('mensaje') <p class="error-text">{{ $message }}</p> @enderror
            </div>

            @error('form')
                <p class="rounded-xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm text-danger sm:col-span-2" role="alert">{{ $message }}</p>
            @enderror

            <div class="sm:col-span-2">
                <button type="submit" class="btn btn-gold w-full py-4 text-base uppercase tracking-wider" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">Solicitar cotización</span>
                    <span wire:loading wire:target="submit">Enviando…</span>
                </button>
            </div>
        </form>
    @endif
</div>
