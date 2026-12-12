<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $artist
 * @property int $order
 */
#[Fillable(['artist', 'order'])]
class Tribute extends Model
{
    use FlushesLandingCache;

    /** @return HasMany<Song, $this> */
    public function songs(): HasMany
    {
        return $this->hasMany(Song::class)->orderBy('order');
    }
}
