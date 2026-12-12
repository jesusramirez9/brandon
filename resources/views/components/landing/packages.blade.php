@use('App\Support\Landing')
@php($packages = Landing::data()['packages'])

<section id="paquetes" class="py-20 sm:py-28">
    <div class="container-site">
        <x-landing.heading :eyebrow="setting('packages_eyebrow')" :title="e(setting('packages_title'))" />

        <div class="mt-10 grid gap-4 lg:grid-cols-3">
            @foreach ($packages as $package)
                <article @class([
                        'relative flex flex-col rounded-[20px] border p-7 sm:p-8',
                        'border-gold' => $package->is_featured,
                        'border-white/10 bg-panel' => ! $package->is_featured,
                    ])
                    @if ($package->is_featured) style="background: linear-gradient(160deg, #3a1170, #1b0b2e)" @endif>
                    @if ($package->is_featured)
                        <span class="absolute right-6 top-0 -translate-y-1/2 rounded-full bg-gold px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-[#1a1020]">{{ setting('packages_featured_label') }}</span>
                    @endif

                    <p class="eyebrow text-violet">{{ $package->duration }}</p>
                    <h3 class="mt-2 font-display text-[40px] uppercase leading-none">{{ $package->name }}</h3>
                    <p class="mt-4 text-[15px] leading-relaxed text-soft">{{ $package->description }}</p>

                    <ul class="mt-6 space-y-3">
                        @foreach ($package->items as $item)
                            <li class="flex items-center gap-3 text-[15px]">
                                <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-gold/15 text-gold"><x-icon.check class="size-3.5" /></span>
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-auto pt-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
                        <p class="font-semibold {{ $package->price ? 'font-display text-2xl text-gold' : 'text-muted' }}">{{ $package->price ?: setting('packages_price_label') }}</p>
                        <a href="#contacto" class="btn btn-white"
                            x-data @click="Livewire.dispatch('select-package', { package: @js($package->name) })">{{ $package->cta ?: 'Cotizar' }}</a>
                    </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
