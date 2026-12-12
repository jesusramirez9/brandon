<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Show;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Agenda')]
class ShowsManager extends Component
{
    use InteractsWithPanel, WithPagination;

    #[Url(as: 'ver')]
    public string $filter = 'proximas';

    public bool $modal = false;

    public ?int $editingId = null;

    #[Validate('required|string|max:120', as: 'título')]
    public string $title = '';

    #[Validate('required|date', as: 'fecha')]
    public string $date = '';

    #[Validate('required|date_format:H:i', as: 'hora')]
    public string $time = '';

    #[Validate('required|string|max:120', as: 'lugar')]
    public string $venue = '';

    #[Validate('required|string|max:80', as: 'ciudad')]
    public string $city = 'Lima';

    #[Validate('nullable|string|max:160', as: 'entradas')]
    public string $ticket_info = '';

    #[Validate('nullable|url|max:500', as: 'link de Google Maps')]
    public string $maps_url = '';

    #[Validate('boolean')]
    public bool $is_published = true;

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->date = today()->addWeek()->toDateString();
        $this->time = '20:00';
        $this->modal = true;
    }

    public function edit(int $id): void
    {
        $show = Show::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $show->id;
        $this->title = $show->title;
        $this->date = $show->date->toDateString();
        $this->time = substr($show->time, 0, 5);
        $this->venue = $show->venue;
        $this->city = $show->city;
        $this->ticket_info = (string) $show->ticket_info;
        $this->maps_url = (string) $show->maps_url;
        $this->is_published = $show->is_published;
        $this->modal = true;
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['ticket_info'] = $data['ticket_info'] ?: null;
        $data['maps_url'] = $data['maps_url'] ?: null;

        if ($this->editingId) {
            Show::findOrFail($this->editingId)->update($data);
            $this->toast('Presentación actualizada');
        } else {
            Show::create($data);
            $this->toast('Presentación creada');
        }

        $this->modal = false;
        $this->resetForm();
    }

    public function togglePublished(int $id): void
    {
        $show = Show::findOrFail($id);
        $show->update(['is_published' => ! $show->is_published]);
        $this->toast($show->is_published ? 'Presentación publicada' : 'Presentación oculta');
    }

    public function delete(int $id): void
    {
        Show::findOrFail($id)->delete();
        $this->toast('Presentación eliminada');
    }

    public function closeModal(): void
    {
        $this->modal = false;
        $this->resetForm();
    }

    protected function resetForm(): void
    {
        $this->reset(['editingId', 'title', 'date', 'time', 'venue', 'city', 'ticket_info', 'maps_url', 'is_published']);
        $this->resetValidation();
    }

    public function render(): View
    {
        $shows = Show::query()
            ->when($this->filter === 'proximas', fn ($q) => $q->whereDate('date', '>=', today())->orderBy('date')->orderBy('time'))
            ->when($this->filter === 'pasadas', fn ($q) => $q->whereDate('date', '<', today())->orderByDesc('date'))
            ->when($this->filter === 'todas', fn ($q) => $q->orderByDesc('date'))
            ->paginate(12);

        return view('livewire.admin.shows-manager', ['shows' => $shows]);
    }
}
