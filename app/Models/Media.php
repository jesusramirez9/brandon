<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Archivo multimedia. `path` y `poster` son rutas relativas a public/:
 *  - "media/..."   → archivos entregados con el proyecto (public/media)
 *  - "storage/..." → archivos subidos desde el panel (disco public)
 *
 * @property int $id
 * @property string $type
 * @property string $path
 * @property string|null $poster
 * @property string|null $title
 * @property string $section
 * @property bool $is_visible
 * @property int $order
 */
#[Fillable(['type', 'path', 'poster', 'title', 'section', 'is_visible', 'order'])]
class Media extends Model
{
    use FlushesLandingCache;

    protected $table = 'media';

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function isVideo(): bool
    {
        return $this->type === 'video';
    }

    public function url(): string
    {
        return asset($this->path);
    }

    public function posterUrl(): ?string
    {
        return $this->poster ? asset($this->poster) : null;
    }

    /**
     * Elimina del disco los archivos subidos desde el panel.
     */
    public static function deleteUploadedFile(?string $path): void
    {
        if ($path && Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
