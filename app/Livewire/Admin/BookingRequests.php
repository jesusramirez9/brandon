<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\BookingRequest;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Solicitudes')]
class BookingRequests extends Component
{
    use InteractsWithPanel, WithPagination;

    #[Url(as: 'estado')]
    public string $status = 'todas';

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function setStatus(int $id, string $status): void
    {
        abort_unless(array_key_exists($status, BookingRequest::STATUSES), 422);

        BookingRequest::findOrFail($id)->update(['status' => $status]);
        $this->toast('Estado actualizado: '.BookingRequest::STATUSES[$status]);
    }

    public function render(): View
    {
        $requests = BookingRequest::query()
            ->when($this->status !== 'todas', fn ($q) => $q->where('status', $this->status))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.booking-requests', [
            'requests' => $requests,
            'counts' => BookingRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
