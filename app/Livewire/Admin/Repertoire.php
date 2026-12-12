<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Tribute;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Repertorio')]
class Repertoire extends Component
{
    use InteractsWithPanel;

    /** @var array<int, array{id: int|null, artist: string, songs: array<int, array{title: string}>}> */
    #[Validate([
        'tributes' => 'array',
        'tributes.*.artist' => 'required|string|max:60',
        'tributes.*.songs' => 'array',
        'tributes.*.songs.*.title' => 'required|string|max:80',
    ], message: [
        'tributes.*.artist.required' => 'Escribe el nombre del grupo.',
        'tributes.*.songs.*.title.required' => 'Escribe el nombre de la canción.',
    ])]
    public array $tributes = [];

    public function mount(): void
    {
        $this->tributes = Tribute::with('songs')->orderBy('order')->get()
            ->map(fn (Tribute $t) => [
                'id' => $t->id,
                'artist' => $t->artist,
                'songs' => $t->songs->map(fn ($s) => ['title' => $s->title])->all(),
            ])->all();
    }

    public function addTribute(): void
    {
        $this->tributes[] = ['id' => null, 'artist' => '', 'songs' => [['title' => '']]];
        $this->dirty = true;
    }

    public function removeTribute(int $index): void
    {
        unset($this->tributes[$index]);
        $this->tributes = array_values($this->tributes);
        $this->dirty = true;
    }

    public function moveTribute(int $index, int $direction): void
    {
        $this->tributes = $this->move($this->tributes, $index, $direction);
    }

    public function addSong(int $tribute): void
    {
        $this->tributes[$tribute]['songs'][] = ['title' => ''];
        $this->dirty = true;
    }

    public function removeSong(int $tribute, int $song): void
    {
        unset($this->tributes[$tribute]['songs'][$song]);
        $this->tributes[$tribute]['songs'] = array_values($this->tributes[$tribute]['songs']);
        $this->dirty = true;
    }

    public function moveSong(int $tribute, int $song, int $direction): void
    {
        $this->tributes[$tribute]['songs'] = $this->move($this->tributes[$tribute]['songs'], $song, $direction);
    }

    public function publish(): void
    {
        $this->validate();

        DB::transaction(function () {
            $keep = [];

            foreach (array_values($this->tributes) as $order => $data) {
                $tribute = Tribute::updateOrCreate(['id' => $data['id']], ['artist' => trim($data['artist']), 'order' => $order]);
                $keep[] = $tribute->id;

                $tribute->songs()->delete();
                foreach (array_values($data['songs']) as $i => $song) {
                    $tribute->songs()->create(['title' => trim($song['title']), 'order' => $i]);
                }

                $this->tributes[$order]['id'] = $tribute->id;
            }

            Tribute::whereNotIn('id', $keep)->get()->each->delete();
        });

        $this->published();
    }

    public function render(): View
    {
        return view('livewire.admin.repertoire');
    }
}
