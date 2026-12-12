@props(['eyebrow' => null, 'title', 'note' => null, 'tone' => 'gold'])

<div {{ $attributes->merge(['class' => 'max-w-3xl']) }}>
    @if ($eyebrow)
        <p @class(['eyebrow', 'text-gold' => $tone === 'gold', 'text-violet' => $tone === 'violet'])>{{ $eyebrow }}</p>
    @endif
    <h2 class="section-title mt-3">{!! $title !!}</h2>
    @if ($note)
        <p class="mt-4 text-[17px] leading-relaxed text-soft">{{ $note }}</p>
    @endif
</div>
