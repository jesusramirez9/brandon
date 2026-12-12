<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property Carbon $date
 * @property string $time
 * @property string $venue
 * @property string $city
 * @property string|null $ticket_info
 * @property string|null $maps_url
 * @property bool $is_published
 */
#[Fillable(['title', 'date', 'time', 'venue', 'city', 'ticket_info', 'maps_url', 'is_published'])]
class Show extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<Show> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** @param Builder<Show> $query */
    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('date', '>=', today());
    }

    public function timeLabel(): string
    {
        return Carbon::createFromFormat('H:i:s', strlen($this->time) === 5 ? $this->time.':00' : $this->time)
            ->format('g:i A');
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->date->format('Y-m-d').' '.$this->time, 'America/Lima');
    }
}
