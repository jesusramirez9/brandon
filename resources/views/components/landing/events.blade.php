@use('App\Support\Landing')
@php($poster = Landing::media('eventos')->first())

<section id="eventos" class="py-20 sm:py-28">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
        <div>
            <x-landing.heading :eyebrow="setting('events_eyebrow')" :title="e(setting('events_title'))" :note="setting('events_text')" />

            <ul class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-[18px] border border-white/10 bg-white/10">
                @foreach (Landing::events() as $event)
                    <li class="bg-panel p-5 sm:p-6">
                        <p class="font-display text-[22px] uppercase leading-none sm:text-[26px]">{{ $event['name'] }}</p>
                        <p class="mt-2 text-sm text-muted">{{ $event['detail'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($poster)
            <figure class="mx-auto w-full max-w-[560px]">
                <img src="{{ $poster->url() }}" alt="{{ $poster->title }}" width="1230" height="1278" loading="lazy" decoding="async"
                    class="w-full rounded-[20px] border border-white/10" style="box-shadow: 0 30px 80px rgba(120, 40, 220, .35)">
            </figure>
        @endif
    </div>
</section>
