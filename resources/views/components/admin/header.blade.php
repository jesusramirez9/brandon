@props(['eyebrow', 'title', 'publishable' => false, 'dirty' => false])

<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="eyebrow text-violet">{{ $eyebrow }}</p>
        <h1 class="mt-2 font-display uppercase leading-none" style="font-size: clamp(36px, 5vw, 52px)">{{ $title }}</h1>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        {{ $slot }}

        @if ($publishable)
            <span @class(['text-sm font-semibold text-gold', 'hidden' => ! $dirty]) wire:dirty.class.remove="hidden">Cambios sin publicar</span>
            <button type="button" wire:click="publish" wire:loading.attr="disabled" wire:target="publish"
                @class([
                    'btn',
                    'btn-gold' => $dirty,
                    'border border-white/15 text-soft hover:border-gold hover:text-gold' => ! $dirty,
                ])
                wire:dirty.class="bg-gold text-[#1a1020] border-transparent">
                <span wire:loading.remove wire:target="publish">Publicar cambios</span>
                <span wire:loading wire:target="publish">Publicando…</span>
            </button>
        @endif
    </div>
</div>
