<?php

namespace App\Models;

use App\Models\Concerns\FlushesLandingCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Archivo multimedia. `path` y `poster` son rutas relativas a public/:
 *  - "media/..."   → archivos entregados con el proyecto (public/media)
 *  - "media/uploads/..." → archivos subidos desde el panel (disco media)
 *  - "storage/..."       → subidas antiguas (disco public, requiere storage:link)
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

    public const UPLOADS_PREFIX = 'media/uploads/';

    /**
     * Guarda un archivo subido en public/media/uploads y devuelve su ruta relativa a public/.
     */
    public static function storeUpload(UploadedFile $file, string $folder): string
    {
        return self::UPLOADS_PREFIX.$file->store($folder, 'media');
    }

    /**
     * Elimina del disco los archivos subidos desde el panel (nunca los de public/media entregados).
     */
    public static function deleteUploadedFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Str::startsWith($path, self::UPLOADS_PREFIX)) {
            Storage::disk('media')->delete(Str::after($path, self::UPLOADS_PREFIX));
        } elseif (Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }
}
