<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Setting;
use App\Models\Show;
use App\Models\Song;
use App\Models\Tribute;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Contenido de la landing leído desde la base de datos y cacheado
 * con Cache::rememberForever. Los modelos limpian la caché al guardar.
 */
class Landing
{
    /** @var array{settings: array<string, string|null>, tributes: Collection<int, Tribute>, packages: Collection<int, Package>, faqs: Collection<int, Faq>, media: Collection<array-key, Collection<int, Media>>}|null */
    protected static ?array $memo = null;

    public static function key(): string
    {
        return config('landing.cache_key', 'landing.content');
    }

    /**
     * @return array{settings: array<string, string|null>, tributes: Collection<int, Tribute>, packages: Collection<int, Package>, faqs: Collection<int, Faq>, media: Collection<array-key, Collection<int, Media>>}
     */
    public static function data(): array
    {
        return static::$memo ??= static::hydrate(Cache::rememberForever(static::key(), fn () => static::export()));
    }

    public static function flush(): void
    {
        static::$memo = null;
        Cache::forget(static::key());
    }

    /**
     * Lee el contenido como arrays planos (la caché no deserializa objetos:
     * config cache.serializable_classes = false).
     *
     * @return array{settings: array<string, string|null>, tributes: array<int, array{tribute: array<string, mixed>, songs: array<int, array<string, mixed>>}>, packages: array<int, array<string, mixed>>, faqs: array<int, array<string, mixed>>, media: array<int, array<string, mixed>>}
     */
    protected static function export(): array
    {
        $settings = [];

        foreach ((array) config('landing.settings', []) as $key => $value) {
            $settings[(string) $key] = $value === null ? null : (string) $value;
        }

        try {
            if (Schema::hasTable('settings')) {
                foreach (Setting::query()->get(['key', 'value']) as $setting) {
                    $settings[$setting->key] = $setting->value;
                }
            }
        } catch (Throwable) {
            // Base de datos no disponible: se usan los valores por defecto.
        }

        return [
            'settings' => $settings,
            'tributes' => static::safe(fn () => Tribute::with('songs')->orderBy('order')->get())
                ->map(fn (Tribute $t) => [
                    'tribute' => $t->getAttributes(),
                    'songs' => $t->songs->map(fn (Song $song) => $song->getAttributes())->values()->all(),
                ])->values()->all(),
            'packages' => static::safe(fn () => Package::orderBy('order')->get())->map(fn (Package $p) => $p->getAttributes())->values()->all(),
            'faqs' => static::safe(fn () => Faq::orderBy('order')->get())->map(fn (Faq $f) => $f->getAttributes())->values()->all(),
            'media' => static::safe(fn () => Media::where('is_visible', true)->orderBy('order')->orderBy('id')->get())->map(fn (Media $m) => $m->getAttributes())->values()->all(),
        ];
    }

    /**
     * Reconstruye los modelos a partir de los arrays cacheados.
     *
     * @param  array{settings: array<string, string|null>, tributes: array<int, array{tribute: array<string, mixed>, songs: array<int, array<string, mixed>>}>, packages: array<int, array<string, mixed>>, faqs: array<int, array<string, mixed>>, media: array<int, array<string, mixed>>}  $raw
     * @return array{settings: array<string, string|null>, tributes: Collection<int, Tribute>, packages: Collection<int, Package>, faqs: Collection<int, Faq>, media: Collection<array-key, Collection<int, Media>>}
     */
    protected static function hydrate(array $raw): array
    {
        return [
            'settings' => $raw['settings'],
            'tributes' => collect($raw['tributes'])->map(function (array $row): Tribute {
                $tribute = (new Tribute)->newFromBuilder($row['tribute']);
                $tribute->setRelation('songs', (new Song)->newCollection(
                    array_map(fn (array $song) => (new Song)->newFromBuilder($song), $row['songs'])
                ));

                return $tribute;
            }),
            'packages' => collect($raw['packages'])->map(fn (array $row): Package => (new Package)->newFromBuilder($row)),
            'faqs' => collect($raw['faqs'])->map(fn (array $row): Faq => (new Faq)->newFromBuilder($row)),
            'media' => collect($raw['media'])->map(fn (array $row): Media => (new Media)->newFromBuilder($row))->groupBy('section'),
        ];
    }

    /**
     * @template TModel
     *
     * @param  callable(): Collection<int, TModel>  $callback
     * @return Collection<int, TModel>
     */
    protected static function safe(callable $callback): Collection
    {
        try {
            return $callback();
        } catch (Throwable) {
            return collect();
        }
    }

    public static function setting(string $key, ?string $default = null): ?string
    {
        $value = static::data()['settings'][$key] ?? null;

        return ($value === null || $value === '') ? $default : (string) $value;
    }

    /**
     * @return Collection<int, Media>
     */
    public static function media(string $section): Collection
    {
        return static::data()['media']->get($section, collect());
    }

    /**
     * Número de WhatsApp con código de país (ej. 51912144739).
     */
    public static function whatsapp(): string
    {
        return preg_replace('/\D/', '', static::setting('whatsapp', config('services.whatsapp.number')));
    }

    /**
     * Número legible sin código de país (ej. 912 144 739).
     */
    public static function whatsappDisplay(): string
    {
        $number = static::whatsapp();
        $local = str_starts_with($number, '51') && strlen($number) === 11 ? substr($number, 2) : $number;

        return trim(chunk_split($local, 3, ' '));
    }

    public static function whatsappUrl(?string $text = null): string
    {
        $url = 'https://wa.me/'.static::whatsapp();

        return $text ? $url.'?text='.rawurlencode($text) : $url;
    }

    public static function bookingEmail(): ?string
    {
        return static::setting('booking_email', config('services.booking.email'));
    }

    /**
     * Tipos de evento de la sección "Eventos": líneas "Nombre | Detalle".
     *
     * @return array<int, array{name: string, detail: string}>
     */
    public static function events(): array
    {
        return collect(explode("\n", str_replace("\r", '', (string) static::setting('events_list', ''))))
            ->map(fn ($line) => array_map('trim', explode('|', $line, 2)))
            ->filter(fn ($parts) => $parts[0] !== '')
            ->map(fn ($parts) => ['name' => $parts[0], 'detail' => $parts[1] ?? ''])
            ->values()
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function socials(): array
    {
        return array_filter([
            'TikTok' => static::setting('tiktok_url'),
            'Instagram' => static::setting('instagram_url'),
            'Facebook' => static::setting('facebook_url'),
            'YouTube' => static::setting('youtube_url'),
        ]);
    }

    /**
     * Presentaciones públicas futuras (para JSON-LD).
     *
     * @return Collection<int, Show>
     */
    public static function upcomingShows(): Collection
    {
        return static::safe(fn () => Show::published()->upcoming()->orderBy('date')->orderBy('time')->limit(20)->get());
    }
}
