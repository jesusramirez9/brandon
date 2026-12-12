@use('App\Support\Landing')
@php($photos = Landing::media('galeria')->reject->isVideo()->take(3)->values())

@if ($photos->isNotEmpty())
<section aria-label="Galería" class="pb-20 sm:pb-28">
    <div class="container-site grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
        @foreach ($photos as $photo)
            <img src="{{ $photo->url() }}" alt="{{ $photo->title }}" loading="lazy" decoding="async"
                @class([
                    'w-full rounded-[18px] border border-white/10 object-cover',
                    'col-span-2 aspect-[4/3] sm:col-span-1 sm:aspect-[4/5]' => $loop->first,
                    'aspect-[4/5]' => ! $loop->first,
                ])>
        @endforeach
    </div>
</section>
@endif
