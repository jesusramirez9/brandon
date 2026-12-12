<div class="grid gap-6 lg:grid-cols-[minmax(0,420px)_1fr] lg:gap-10">
    {{-- Calendario --}}
    <div class="card self-start p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <button type="button" wire:click="previousMonth" @disabled(! $this->canGoBack())
                class="flex size-11 items-center justify-center rounded-full border border-white/15 text-xl transition hover:border-gold hover:text-gold disabled:cursor-not-allowed disabled:opacity-30"
                aria-label="Mes anterior">‹</button>
            <p class="font-display text-[26px] uppercase" aria-live="polite">{{ $monthLabel }}</p>
            <button type="button" wire:click="nextMonth"
                class="flex size-11 items-center justify-center rounded-full border border-white/15 text-xl transition hover:border-gold hover:text-gold"
                aria-label="Mes siguiente">›</button>
        </div>

        <div class="mt-5 grid grid-cols-7 gap-1.5 text-center" role="grid" wire:loading.class="opacity-60">
            @foreach ($weekdays as $weekday)
                <span class="pb-1 text-xs font-bold uppercase tracking-wider text-muted" role="columnheader">{{ $weekday }}</span>
            @endforeach

            @foreach ($days as $day)
                @if (! $day['inMonth'])
                    <span class="flex aspect-square items-center justify-center text-sm text-white/15" aria-hidden="true">{{ $day['day'] }}</span>
                @else
                    @php($isSelected = $selected === $day['date'])
                    <button type="button" wire:key="day-{{ $day['date'] }}" wire:click="selectDay('{{ $day['date'] }}')"
                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                        aria-label="{{ $day['day'] }}{{ $day['hasShow'] ? ', presentación' : '' }}"
                        @class([
                            'relative flex aspect-square min-h-9 items-center justify-center rounded-xl text-sm transition',
                            'bg-gold font-bold text-[#1a1020]' => $isSelected,
                            'font-bold text-white' => ! $isSelected && $day['hasShow'],
                            'text-soft hover:bg-white/5' => ! $isSelected && ! $day['hasShow'],
                            'ring-2 ring-inset ring-gold' => $day['isToday'] && ! $isSelected,
                        ])
                        @if ($day['hasShow'] && ! $isSelected) style="background: rgba(160, 80, 255, .22)" @endif>
                        {{ $day['day'] }}
                        @if ($day['hasShow'])
                            <span @class(['absolute bottom-1 size-1.5 rounded-full', 'bg-gold' => ! $isSelected, 'bg-[#1a1020]' => $isSelected])></span>
                        @endif
                    </button>
                @endif
            @endforeach
        </div>

        <div class="mt-5 flex flex-wrap gap-5 border-t border-white/10 pt-4 text-xs text-muted">
            <span class="flex items-center gap-2"><span class="size-3.5 rounded" style="background: rgba(160, 80, 255, .22)"></span><span class="size-1.5 -ml-1 rounded-full bg-gold"></span>Presentación</span>
            <span class="flex items-center gap-2"><span class="size-3.5 rounded ring-2 ring-inset ring-gold"></span>Hoy</span>
        </div>
    </div>

    {{-- Lista del mes --}}
    <div class="space-y-3" aria-live="polite">
        @forelse ($this->shows as $show)
            @php($isSelected = $selected === $show->date->toDateString())
            <article wire:key="show-{{ $show->id }}" @class([
                    'card flex gap-5 p-5 transition sm:p-6',
                    'border-gold bg-[#21122f]' => $isSelected,
                ])>
                <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-2xl border border-white/10 bg-ink py-3 text-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-gold">{{ $show->date->locale('es')->translatedFormat('D') }}</span>
                    <span class="font-display text-[34px] leading-none">{{ $show->date->day }}</span>
                </div>
                <div class="min-w-0">
                    <h3 class="text-lg font-bold leading-snug">{{ $show->title }}</h3>
                    <p class="mt-1 text-[15px] text-soft">{{ $show->venue }} · {{ $show->city }}</p>
                    <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-muted">
                        <span>{{ $show->timeLabel() }}</span>
                        @if ($show->ticket_info)
                            <span>· {{ $show->ticket_info }}</span>
                        @endif
                        @if ($show->maps_url)
                            <a href="{{ $show->maps_url }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center font-semibold text-gold hover:underline">Ver mapa</a>
                        @endif
                    </p>
                </div>
            </article>
        @empty
            <div class="card flex h-full flex-col items-start justify-center gap-5 p-7 sm:p-10">
                <p class="max-w-md text-[17px] leading-relaxed text-soft">{{ setting('agenda_empty') }}</p>
                <a href="#contacto" class="btn btn-gold">Reservar una fecha</a>
            </div>
        @endforelse
    </div>
</div>
