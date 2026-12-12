@use('App\Support\Landing')
@php($image = Landing::media('live')->first())

<section aria-labelledby="live-title" class="pb-20 sm:pb-28">
    <div class="container-site">
        <div class="grid items-center gap-8 overflow-hidden rounded-3xl bg-linear-to-r from-[#2a0d52] via-[#4b14a0] to-[#2a0d52] p-6 sm:p-10 md:grid-cols-2 lg:gap-12 lg:p-14">
            <div>
                <p class="eyebrow text-gold">{{ setting('live_eyebrow') }}</p>
                <h2 id="live-title" class="section-title mt-3">
                    Todos los {{ setting('live_day') }} <span class="text-gold">{{ setting('live_time') }}</span>
                </h2>
                <p class="mt-4 text-[17px] leading-relaxed text-soft">{{ setting('live_text') }}</p>

                <div class="mt-7 flex flex-wrap gap-2.5">
                    @foreach (Landing::socials() as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center rounded-full border border-white/25 bg-white/5 px-5 text-sm font-semibold transition hover:border-gold hover:text-gold">{{ $network }}</a>
                    @endforeach
                </div>
            </div>

            @if ($image)
                <img src="{{ $image->url() }}" alt="{{ $image->title }}" loading="lazy" decoding="async"
                    class="max-h-[560px] w-full rounded-2xl object-cover object-top">
            @endif
        </div>
    </div>
</section>
