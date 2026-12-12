<div>
    <x-admin.header eyebrow="Antes de reservar" title="Preguntas" publishable :dirty="$dirty">
        <button type="button" wire:click="add" class="btn border border-white/15 text-soft hover:border-gold hover:text-gold">+ Agregar pregunta</button>
    </x-admin.header>

    <div class="space-y-3">
        @forelse ($faqs as $i => $faq)
            <section wire:key="faq-{{ $faq['id'] ?? 'new-'.$i }}" class="card flex gap-4 p-5">
                <span class="pt-3 font-display text-2xl text-violet">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="min-w-0 flex-1 space-y-3">
                    <div>
                        <input type="text" wire:model.blur="faqs.{{ $i }}.question" placeholder="Pregunta" aria-label="Pregunta {{ $i + 1 }}"
                            @class(['field font-semibold', 'field-error' => $errors->has("faqs.$i.question")])>
                        @error("faqs.$i.question") <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <textarea rows="2" wire:model.blur="faqs.{{ $i }}.answer" placeholder="Respuesta" aria-label="Respuesta {{ $i + 1 }}"
                            @class(['field', 'field-error' => $errors->has("faqs.$i.answer")])></textarea>
                        @error("faqs.$i.answer") <p class="error-text">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <x-admin.order-buttons up="moveFaq({{ $i }}, -1)" down="moveFaq({{ $i }}, 1)" :first="$loop->first" :last="$loop->last" />
                    <button type="button" wire:click="remove({{ $i }})" class="min-h-9 text-xs font-semibold text-danger hover:underline">Eliminar</button>
                </div>
            </section>
        @empty
            <div class="card p-10 text-center text-muted">Sin preguntas. Agrega la primera.</div>
        @endforelse
    </div>
</div>
