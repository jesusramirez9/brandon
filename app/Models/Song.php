<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tribute_id
 * @property string $title
 * @property int $order
 */
#[Fillable(['tribute_id', 'title', 'order'])]
class Song extends Model
{
    use FlushesLandingCache;

    /** @return BelongsTo<Tribute, $this> */
    public function tribute(): BelongsTo
    {
        return $this->belongsTo(Tribute::class);
    }
}
