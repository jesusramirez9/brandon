<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Media;
use App\Support\Landing;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Multimedia')]
class MediaManager extends Component
{
    use InteractsWithPanel, WithFileUploads;

    #[Url(as: 'seccion')]
    public string $section = 'todas';

    /** @var TemporaryUploadedFile|null */
    public $upload = null;

    public string $uploadTitle = '';

    public string $uploadSection = 'videos';

    /** @var TemporaryUploadedFile|null */
    public $posterFile = null;

    /** @var array<int, array{title: string, section: string}> Ediciones locales de título y sección. */
    public array $items = [];

    public function mount(): void
    {
        $this->loadItems();
    }

    protected function loadItems(): void
    {
        $this->items = Media::orderBy('order')->get(['id', 'title', 'section'])
            ->mapWithKeys(fn (Media $m) => [$m->id => ['title' => (string) $m->title, 'section' => $m->section]])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    protected function sections(): array
    {
        return config('landing.media_sections');
    }

    public function saveUpload(): void
    {
        $this->validate([
            'upload' => 'required|file|mimes:mp4,jpg,jpeg,png,webp|max:51200',
            'uploadTitle' => 'nullable|string|max:120',
            'uploadSection' => 'required|in:'.implode(',', array_keys($this->sections())),
        ], [
            'upload.mimes' => 'Formatos permitidos: MP4 (video) o JPG, PNG, WebP (foto).',
            'upload.max' => 'El archivo supera los 50 MB.',
        ], ['upload' => 'archivo', 'uploadTitle' => 'título', 'uploadSection' => 'sección']);

        $isVideo = str_starts_with((string) $this->upload->getMimeType(), 'video/');

        if (! $isVideo && $this->upload->getSize() > 5 * 1024 * 1024) {
            $this->addError('upload', 'Las fotos deben pesar máximo 5 MB.');

            return;
        }

        $stored = $this->upload->store('media/'.($isVideo ? 'videos' : 'fotos'), 'public');

        $media = Media::create([
            'type' => $isVideo ? 'video' : 'foto',
            'path' => 'storage/'.$stored,
            'title' => trim($this->uploadTitle) ?: null,
            'section' => $this->uploadSection,
            'is_visible' => true,
            'order' => (int) Media::where('section', $this->uploadSection)->max('order') + 1,
        ]);

        $this->items[$media->id] = ['title' => (string) $media->title, 'section' => $media->section];
        $this->reset(['upload', 'uploadTitle']);
        $this->toast($isVideo ? 'Video subido. Genera su poster para que cargue más rápido.' : 'Foto subida');
    }

    public function savePoster(int $id): void
    {
        $this->validate(['posterFile' => 'required|image|max:5120'], [], ['posterFile' => 'poster']);

        $media = Media::findOrFail($id);
        Media::deleteUploadedFile($media->poster);

        $media->update(['poster' => 'storage/'.$this->posterFile->store('media/posters', 'public')]);
        $this->posterFile = null;
        $this->toast('Poster actualizado');
    }

    public function toggleVisible(int $id): void
    {
        $media = Media::findOrFail($id);
        $media->update(['is_visible' => ! $media->is_visible]);
        $this->toast($media->is_visible ? 'Visible en la web' : 'Oculto en la web');
    }

    public function moveItem(int $id, int $direction): void
    {
        $media = Media::findOrFail($id);
        $siblings = Media::where('section', $media->section)->orderBy('order')->orderBy('id')->pluck('id')->values()->all();
        $index = array_search($id, $siblings, true);

        if ($index === false) {
            return;
        }

        $wasDirty = $this->dirty;
        $siblings = $this->move($siblings, $index, $direction);
        $this->dirty = $wasDirty;

        DB::transaction(function () use ($siblings) {
            foreach ($siblings as $order => $siblingId) {
                Media::whereKey($siblingId)->update(['order' => $order]);
            }
        });

        Landing::flush();
        $this->toast('Orden actualizado');
    }

    public function delete(int $id): void
    {
        $media = Media::findOrFail($id);
        Media::deleteUploadedFile($media->path);
        Media::deleteUploadedFile($media->poster);
        $media->delete();

        unset($this->items[$id]);
        $this->toast('Archivo eliminado');
    }

    public function publish(): void
    {
        $sections = implode(',', array_keys($this->sections()));

        $this->validate([
            'items.*.title' => 'nullable|string|max:120',
            'items.*.section' => 'required|in:'.$sections,
        ], [], ['items.*.title' => 'título', 'items.*.section' => 'sección']);

        DB::transaction(function () {
            foreach ($this->items as $id => $data) {
                Media::whereKey($id)->first()?->update([
                    'title' => trim($data['title']) ?: null,
                    'section' => $data['section'],
                ]);
            }
        });

        $this->published();
    }

    public function render(): View
    {
        $media = Media::query()
            ->when($this->section !== 'todas', fn ($q) => $q->where('section', $this->section))
            ->orderByRaw("CASE section WHEN 'hero' THEN 1 WHEN 'videos' THEN 2 WHEN 'galeria' THEN 3 WHEN 'eventos' THEN 4 WHEN 'live' THEN 5 ELSE 6 END")
            ->orderBy('order')
            ->orderBy('id')
            ->get();

        return view('livewire.admin.media-manager', [
            'media' => $media,
            'sections' => $this->sections(),
        ]);
    }
}
