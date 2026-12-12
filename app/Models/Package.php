<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $duration
 * @property string $description
 * @property array<int, string> $items
 * @property string|null $price
 * @property string|null $cta
 * @property bool $is_featured
 * @property int $order
 */
#[Fillable(['name', 'duration', 'description', 'items', 'price', 'cta', 'is_featured', 'order'])]
class Package extends Model
{
    use FlushesLandingCache;

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'is_featured' => 'boolean',
        ];
    }
}
