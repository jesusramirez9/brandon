@php
    $url = setting('sponsor_url', 'https://trepstom.com');
    $logo = setting('sponsor_logo');
@endphp

<section aria-label="{{ setting('sponsor_eyebrow') }}" class="pb-16">
    <div class="container-site">
        <a href="{{ $url }}" target="_blank" rel="noopener" data-track="sponsor"
            class="group flex flex-col gap-6 rounded-[20px] border border-white/10 bg-panel p-7 transition hover:border-gold sm:flex-row sm:items-center sm:justify-between sm:p-10">
            <div>
                <p class="eyebrow text-gold">{{ setting('sponsor_eyebrow') }}</p>
                @if ($logo)
                    <img src="{{ asset($logo) }}" alt="{{ setting('sponsor_name') }}" class="mt-3 h-12 w-auto" loading="lazy">
                @else
                    <p class="mt-2 font-display uppercase leading-none" style="font-size: clamp(32px, 4vw, 44px)">{{ setting('sponsor_name') }}</p>
                @endif
                <p class="mt-3 max-w-xl text-[15px] text-soft">{{ setting('sponsor_text') }}</p>
            </div>
            <span class="btn btn-white shrink-0 self-start sm:self-auto">Visitar {{ setting('sponsor_name') }}</span>
        </a>
    </div>
</section>
