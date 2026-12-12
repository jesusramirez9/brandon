<?php

use App\Models\Media;
use App\Models\Setting;
use App\Support\Landing;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Revisa que cada archivo multimedia exista en public/ y mueve las subidas
| antiguas (storage/app/public → public/media/uploads), que dependían de storage:link.
|   php artisan media:check          → solo diagnostica
|   php artisan media:check --fix    → además mueve los archivos y corrige las rutas
*/
Artisan::command('media:check {--fix : Mover subidas antiguas a public/media/uploads}', function () {
    $fix = (bool) $this->option('fix');
    $moved = 0;
    $missing = [];

    $relocate = function (?string $path) use ($fix, &$moved): ?string {
        if (! $path || ! str_starts_with($path, 'storage/') || ! $fix) {
            return $path;
        }

        $relative = substr($path, strlen('storage/'));            // media/fotos/x.jpg
        $newRelative = preg_replace('#^media/#', '', $relative);   // fotos/x.jpg

        if (Storage::disk('public')->exists($relative)) {
            Storage::disk('media')->put($newRelative, Storage::disk('public')->get($relative));
            Storage::disk('public')->delete($relative);
            $moved++;
        }

        return Media::UPLOADS_PREFIX.$newRelative;
    };

    foreach (Media::all() as $media) {
        $media->path = $relocate($media->path);
        $media->poster = $relocate($media->poster);
        if ($media->isDirty()) {
            $media->save();
        }

        foreach (array_filter([$media->path, $media->poster]) as $file) {
            if (! file_exists(public_path($file))) {
                $missing[] = [$media->id, $media->section, $file];
            }
        }
    }

    $logo = Setting::firstWhere('key', 'sponsor_logo');
    if ($logo?->value) {
        $logo->update(['value' => $relocate($logo->value)]);
        if (! file_exists(public_path($logo->value))) {
            $missing[] = ['-', 'auspiciador', $logo->value];
        }
    }

    Landing::flush();

    $this->info('Carpeta pública: '.public_path());
    if ($fix) {
        $this->info("Archivos movidos a public/media/uploads: {$moved}");
    }

    if ($missing) {
        $this->warn('Archivos que NO existen en el servidor (la web no podrá mostrarlos):');
        $this->table(['ID', 'Sección', 'Ruta (relativa a public/)'], $missing);
    } else {
        $this->info('Todos los archivos multimedia existen.');
    }
})->purpose('Diagnostica y corrige las rutas de imágenes y videos');
