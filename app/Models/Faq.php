<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $question
 * @property string $answer
 * @property int $order
 */
#[Fillable(['question', 'answer', 'order'])]
class Faq extends Model
{
    use FlushesLandingCache;
}
