<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property Carbon|null $event_date
 * @property string $event_type
 * @property string $package
 * @property string|null $location
 * @property string|null $message
 * @property string $status
 * @property string|null $ip
 * @property Carbon|null $created_at
 */
#[Fillable(['name', 'phone', 'event_date', 'event_type', 'package', 'location', 'message', 'status', 'ip'])]
class BookingRequest extends Model
{
    public const STATUSES = [
        'nueva' => 'Nueva',
        'contactado' => 'Contactado',
        'cerrado' => 'Cerrado',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
        ];
    }

    public function whatsappUrl(?string $text = null): string
    {
        $url = 'https://wa.me/51'.$this->phone;

        return $text ? $url.'?text='.rawurlencode($text) : $url;
    }

    public function phoneFormatted(): string
    {
        return trim(chunk_split($this->phone, 3, ' '));
    }
}
