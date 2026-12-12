@use('App\Support\Landing')
@php($tributes = Landing::data()['tributes'])

<section id="repertorio" class="py-20 sm:py-28">
    <div class="container-site">
        <x-landing.heading :eyebrow="setting('repertoire_eyebrow')" :title="e(setting('repertoire_title'))" :note="setting('repertoire_note')" />

        <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($tributes as $tribute)
                <article class="card p-6">
                    <p class="eyebrow text-gold">Tributo a</p>
                    <h3 class="mt-2 font-display text-[32px] uppercase leading-none">{{ $tribute->artist }}</h3>
                    <ol class="mt-5 space-y-3 border-t border-white/10 pt-5">
                        @foreach ($tribute->songs as $song)
                            <li class="flex gap-3 text-[15px] text-soft">
                                <span class="font-bold text-violet tabular-nums">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                {{ $song->title }}
                            </li>
                        @endforeach
                    </ol>
                </article>
            @endforeach
        </div>
    </div>
</section>
