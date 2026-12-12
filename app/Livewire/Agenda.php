<?php

namespace App\Livewire;

use App\Models\Show;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * @property-read Collection<int, Show> $shows
 */
class Agenda extends Component
{
    public int $year;

    public int $month;

    public ?string $selected = null;

    public function mount(): void
    {
        $this->year = (int) today()->year;
        $this->month = (int) today()->month;
    }

    public function current(): CarbonImmutable
    {
        return (new CarbonImmutable(sprintf('%04d-%02d-01', $this->year, $this->month)))->settings(['locale' => 'es']);
    }

    public function canGoBack(): bool
    {
        return $this->current()->gt(today()->startOfMonth());
    }

    public function previousMonth(): void
    {
        if ($this->canGoBack()) {
            $this->setMonth($this->current()->subMonth());
        }
    }

    public function nextMonth(): void
    {
        $this->setMonth($this->current()->addMonth());
    }

    public function selectDay(string $date): void
    {
        $this->selected = $this->selected === $date ? null : $date;
    }

    protected function setMonth(CarbonImmutable $date): void
    {
        $this->year = $date->year;
        $this->month = $date->month;
        $this->selected = null;
        unset($this->shows);
    }

    /**
     * Presentaciones publicadas del mes visible.
     *
     * @return Collection<int, Show>
     */
    #[Computed]
    public function shows(): Collection
    {
        return Show::published()
            ->whereYear('date', $this->year)
            ->whereMonth('date', $this->month)
            ->orderBy('date')
            ->orderBy('time')
            ->get();
    }

    public function render(): View
    {
        $month = $this->current();
        $start = $month->startOfWeek(CarbonImmutable::MONDAY);
        $end = $month->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        $showDates = $this->shows->map(fn (Show $show) => $show->date->toDateString())->unique()->all();

        $days = [];
        for ($day = $start; $day->lte($end); $day = $day->addDay()) {
            $days[] = [
                'date' => $day->toDateString(),
                'day' => $day->day,
                'inMonth' => $day->month === $month->month,
                'isToday' => $day->isToday(),
                'hasShow' => in_array($day->toDateString(), $showDates, true),
            ];
        }

        return view('livewire.agenda', [
            'monthLabel' => $month->translatedFormat('F Y'),
            'days' => $days,
            'weekdays' => ['L', 'M', 'M', 'J', 'V', 'S', 'D'],
        ]);
    }
}
