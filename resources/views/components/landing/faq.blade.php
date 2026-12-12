@use('App\Support\Landing')

<section id="faq" class="pb-20 sm:pb-28">
    <div class="container-site grid gap-10 lg:grid-cols-[1fr_1.4fr] lg:gap-16">
        <x-landing.heading :eyebrow="setting('faq_eyebrow')" :title="e(setting('faq_title'))" tone="violet" />

        <div class="border-t border-white/10">
            @foreach (Landing::data()['faqs'] as $faq)
                <details class="group border-b border-white/10" @if ($loop->first) open @endif>
                    <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-6 py-5 text-[17px] font-semibold">
                        {{ $faq->question }}
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full border border-white/15 text-gold transition group-open:rotate-45" aria-hidden="true">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14" /></svg>
                        </span>
                    </summary>
                    <p class="pb-6 pr-12 text-[15px] leading-relaxed text-soft">{{ $faq->answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
