@use('App\Support\Landing')
@php($videos = Landing::media('videos')->filter->isVideo()->values())

@if ($videos->isNotEmpty())
<section id="videos" class="bg-linear-to-b from-ink via-[#1b0b2e] to-ink py-20 sm:py-28">
    <div class="container-site">
        <x-landing.heading :eyebrow="setting('videos_eyebrow')" :title="e(setting('videos_title'))" :note="setting('videos_note')" tone="violet" />

        <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4"
            x-data="{
                active: null,
                toggle(i) {
                    const videos = this.$root.querySelectorAll('video');
                    if (this.active === i) {
                        videos[i].muted = true;
                        this.active = null;
                        return;
                    }
                    videos.forEach((video, j) => { video.muted = j !== i; });
                    videos[i].currentTime = 0;
                    videos[i].play();
                    this.active = i;
                },
            }">
            @foreach ($videos as $video)
                <button type="button" @click="toggle({{ $loop->index }})"
                    :aria-pressed="(active === {{ $loop->index }}).toString()"
                    aria-label="Activar sonido: {{ $video->title }}"
                    class="group relative aspect-[9/16] overflow-hidden rounded-[18px] border border-white/10 bg-panel text-left focus-visible:outline-2 focus-visible:outline-gold"
                    :class="active === {{ $loop->index }} && 'border-gold'">
                    <video class="absolute inset-0 size-full object-cover" autoplay muted loop playsinline preload="metadata"
                        @if ($video->poster) poster="{{ $video->posterUrl() }}" @endif
                        x-intersect:enter="$el.play().catch(() => {})" x-intersect:leave="$el.pause()">
                        <source src="{{ $video->url() }}" type="video/mp4">
                    </video>
                    <span class="absolute inset-0 bg-linear-to-t from-ink/85 via-transparent to-transparent" aria-hidden="true"></span>

                    <span class="absolute left-2.5 top-2.5 rounded-full px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider backdrop-blur sm:left-3 sm:top-3 sm:text-xs"
                        :class="active === {{ $loop->index }} ? 'bg-gold text-[#1a1020]' : 'bg-ink/70 text-white'"
                        x-text="active === {{ $loop->index }} ? 'Sonido ON' : 'Activar sonido'">Activar sonido</span>

                    @if ($video->title)
                        <span class="absolute inset-x-4 bottom-4 hidden font-display text-[26px] uppercase leading-none sm:block">{{ $video->title }}</span>
                    @endif
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif
