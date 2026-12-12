<?php

namespace App\Models\Concerns;

use App\Support\Landing;

/**
 * Limpia la caché de la landing cada vez que el modelo se guarda o elimina.
 */
trait FlushesLandingCache
{
    public static function bootFlushesLandingCache(): void
    {
        static::saved(fn () => Landing::flush());
        static::deleted(fn () => Landing::flush());
    }
}
