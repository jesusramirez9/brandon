<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Package;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Paquetes')]
class Packages extends Component
{
    use InteractsWithPanel;

    /** @var array<int, array<string, mixed>> */
    #[Validate([
        'packages' => 'array|min:1',
        'packages.*.name' => 'required|string|max:60',
        'packages.*.duration' => 'required|string|max:40',
        'packages.*.description' => 'required|string|max:400',
        'packages.*.items' => 'required|string|max:1000',
        'packages.*.price' => 'nullable|string|max:40',
        'packages.*.cta' => 'nullable|string|max:40',
    ], message: [
        'packages.*.name.required' => 'Escribe el nombre del paquete.',
        'packages.*.duration.required' => 'Indica la duración.',
        'packages.*.description.required' => 'Escribe una descripción.',
        'packages.*.items.required' => 'Agrega al menos un ítem.',
    ])]
    public array $packages = [];

    /** Índice del paquete destacado ("Más pedido"). */
    public ?int $featured = null;

    public function mount(): void
    {
        $this->packages = Package::orderBy('order')->get()->map(fn (Package $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'duration' => $p->duration,
            'description' => $p->description,
            'items' => implode("\n", $p->items ?? []),
            'price' => (string) $p->price,
            'cta' => (string) $p->cta,
        ])->all();

        $this->featured = null;
        foreach (Package::orderBy('order')->pluck('is_featured')->values() as $i => $isFeatured) {
            if ($isFeatured) {
                $this->featured = (int) $i;
                break;
            }
        }
    }

    public function add(): void
    {
        $this->packages[] = ['id' => null, 'name' => '', 'duration' => '', 'description' => '', 'items' => '', 'price' => '', 'cta' => 'Cotizar'];
        $this->dirty = true;
    }

    public function remove(int $index): void
    {
        unset($this->packages[$index]);
        $this->packages = array_values($this->packages);
        $this->featured = match (true) {
            $this->featured === $index => null,
            $this->featured > $index => $this->featured - 1,
            default => $this->featured,
        };
        $this->dirty = true;
    }

    public function moveUp(int $index): void
    {
        $this->reorder($index, -1);
    }

    public function moveDown(int $index): void
    {
        $this->reorder($index, 1);
    }

    protected function reorder(int $index, int $direction): void
    {
        $target = $index + $direction;
        $this->packages = $this->move($this->packages, $index, $direction);

        if ($this->featured === $index) {
            $this->featured = $target;
        } elseif ($this->featured === $target) {
            $this->featured = $index;
        }
    }

    public function publish(): void
    {
        $this->validate();

        DB::transaction(function () {
            $keep = [];

            foreach (array_values($this->packages) as $order => $data) {
                $items = collect(explode("\n", str_replace("\r", '', (string) $data['items'])))->map(fn ($i) => trim($i))->filter()->values()->all();

                $package = Package::updateOrCreate(['id' => $data['id']], [
                    'name' => trim($data['name']),
                    'duration' => trim($data['duration']),
                    'description' => trim($data['description']),
                    'items' => $items,
                    'price' => trim((string) $data['price']) ?: null,
                    'cta' => trim((string) $data['cta']) ?: null,
                    'is_featured' => $this->featured === $order,
                    'order' => $order,
                ]);

                $keep[] = $package->id;
                $this->packages[$order]['id'] = $package->id;
            }

            Package::whereNotIn('id', $keep)->get()->each->delete();
        });

        $this->published();
    }

    public function render(): View
    {
        return view('livewire.admin.packages');
    }
}
