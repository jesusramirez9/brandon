@props(['up', 'down', 'first' => false, 'last' => false])

<div class="flex gap-1">
    <button type="button" wire:click="{{ $up }}" @disabled($first) class="flex size-9 items-center justify-center rounded-lg border border-white/10 text-muted hover:border-gold hover:text-gold disabled:opacity-25" aria-label="Subir">↑</button>
    <button type="button" wire:click="{{ $down }}" @disabled($last) class="flex size-9 items-center justify-center rounded-lg border border-white/10 text-muted hover:border-gold hover:text-gold disabled:opacity-25" aria-label="Bajar">↓</button>
</div>
