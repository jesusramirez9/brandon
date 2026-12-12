<?php

namespace App\Livewire\Admin\Concerns;

use App\Support\Landing;

trait InteractsWithPanel
{
    /** Hay cambios locales aún no publicados en la web. */
    public bool $dirty = false;

    public function updated(string $property): void
    {
        $ignored = ['dirty', 'section', 'status', 'filter', 'posterFile', 'modal'];

        if (! in_array($property, $ignored, true) && ! str_starts_with($property, 'upload')) {
            $this->dirty = true;
        }
    }

    protected function toast(string $message): void
    {
        $this->dispatch('toast', message: $message);
    }

    protected function published(string $message = 'Cambios publicados en la web'): void
    {
        Landing::flush();
        $this->dirty = false;
        $this->toast($message);
    }

    /**
     * Mueve un elemento de un arreglo una posición arriba (-1) o abajo (+1).
     *
     * @param  array<int, mixed>  $items
     * @return array<int, mixed>
     */
    protected function move(array $items, int $index, int $direction): array
    {
        $target = $index + $direction;

        if (! isset($items[$index], $items[$target])) {
            return $items;
        }

        [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
        $this->dirty = true;

        return array_values($items);
    }
}
