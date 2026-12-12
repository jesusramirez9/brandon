<?php

use App\Http\Controllers\Admin\ExportBookingRequestsController;
use App\Livewire\Admin;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

/*
| Panel administrativo. Login, logout, recuperación de contraseña y 2FA
| los registra Laravel Fortify bajo el prefijo /admin (config/fortify.php).
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\Dashboard::class)->name('dashboard');
    Route::get('solicitudes', Admin\BookingRequests::class)->name('requests');
    Route::get('solicitudes/exportar', ExportBookingRequestsController::class)->name('requests.export');
    Route::get('agenda', Admin\ShowsManager::class)->name('agenda');
    Route::get('repertorio', Admin\Repertoire::class)->name('repertoire');
    Route::get('paquetes', Admin\Packages::class)->name('packages');
    Route::get('multimedia', Admin\MediaManager::class)->name('media');
    Route::get('preguntas', Admin\Faqs::class)->name('faqs');
    Route::get('ajustes', Admin\Settings::class)->name('settings');
    Route::view('perfil', 'admin.profile')->name('profile');
});
