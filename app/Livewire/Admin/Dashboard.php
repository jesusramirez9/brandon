<?php

namespace App\Livewire\Admin;

use App\Models\BookingRequest;
use App\Models\Show;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Resumen')]
class Dashboard extends Component
{
    public function render(): View
    {
        return view('livewire.admin.dashboard', [
            'newRequests' => BookingRequest::where('status', 'nueva')->count(),
            'totalRequests' => BookingRequest::count(),
            'nextShow' => Show::published()->upcoming()->orderBy('date')->orderBy('time')->first(),
            'publishedShows' => Show::published()->upcoming()->count(),
            'latest' => BookingRequest::latest()->limit(3)->get(),
        ]);
    }
}
