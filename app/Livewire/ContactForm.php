<?php

namespace App\Livewire;

use App\Mail\NuevaSolicitud;
use App\Models\BookingRequest;
use App\Support\Landing;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ContactForm extends Component
{
    #[Validate('required|string|min:2|max:80', as: 'nombre')]
    public string $nombre = '';

    #[Validate('required|regex:/^9\d{8}$/', as: 'celular', message: ['regex' => 'Celular de 9 dígitos, empieza con 9.'], onUpdate: false)]
    public string $celular = '';

    #[Validate('nullable|date|after_or_equal:today', as: 'fecha', message: ['after_or_equal' => 'La fecha no puede ser anterior a hoy.'])]
    public ?string $fecha = null;

    #[Validate('required|string|max:40', as: 'tipo de evento')]
    public string $tipo = '';

    #[Validate('required|string|max:60', as: 'paquete')]
    public string $paquete = '';

    #[Validate('nullable|string|max:120', as: 'distrito / ciudad')]
    public string $lugar = '';

    #[Validate('nullable|string|max:1000', as: 'mensaje')]
    public string $mensaje = '';

    /** Honeypot anti-spam: debe quedar vacío. */
    public string $website = '';

    public bool $sent = false;

    /** @var array<string, string> */
    public array $result = [];

    /** Máximo de envíos por IP cada 10 minutos. */
    protected const MAX_ATTEMPTS = 3;

    public function updatedCelular(string $value): void
    {
        $this->celular = preg_replace('/[\s\-]+/', '', $value);
        $this->validateOnly('celular');
    }

    #[On('select-package')]
    public function selectPackage(string $package): void
    {
        if (in_array($package, $this->packages(), true)) {
            $this->paquete = $package;
            $this->resetValidation('paquete');
        }

        $this->sent = false;
    }

    public function submit(): void
    {
        $this->celular = preg_replace('/[\s\-]+/', '', $this->celular);

        // Honeypot: un bot llenó el campo oculto. Simulamos éxito sin guardar nada.
        if ($this->website !== '') {
            $this->finish(null);

            return;
        }

        $key = 'booking-request:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);
            $this->addError('form', "Recibimos varias solicitudes desde tu conexión. Intenta en {$minutes} min o escríbenos por WhatsApp.");

            return;
        }

        $this->validate();

        if (! in_array($this->tipo, config('landing.event_types'), true)) {
            $this->addError('tipo', 'Selecciona un tipo de evento válido.');

            return;
        }

        if (! in_array($this->paquete, $this->packages(), true)) {
            $this->addError('paquete', 'Selecciona un paquete válido.');

            return;
        }

        RateLimiter::hit($key, 600);

        $booking = BookingRequest::create([
            'name' => trim($this->nombre),
            'phone' => $this->celular,
            'event_date' => $this->fecha ?: null,
            'event_type' => $this->tipo,
            'package' => $this->paquete,
            'location' => trim($this->lugar) ?: null,
            'message' => trim($this->mensaje) ?: null,
            'status' => 'nueva',
            'ip' => request()->ip(),
        ]);

        if ($email = Landing::bookingEmail()) {
            Mail::to($email)->queue(new NuevaSolicitud($booking));
        }

        $this->dispatch('lead-generated', event_type: $booking->event_type, package: $booking->package);

        $this->finish($booking);
    }

    protected function finish(?BookingRequest $booking): void
    {
        $date = $this->fecha ? (new CarbonImmutable($this->fecha))->settings(['locale' => 'es'])->translatedFormat('j \d\e F') : 'fecha por definir';

        $message = strtr(setting('wa_confirm_message', ''), [
            '{tipo}' => mb_strtolower($this->tipo ?: 'evento'),
            '{fecha}' => $date,
            '{lugar}' => trim($this->lugar) ?: 'lugar por definir',
            '{nombre}' => trim($this->nombre),
        ]);

        $this->result = [
            'nombre' => trim($this->nombre),
            'celular' => trim(chunk_split($this->celular, 3, ' ')),
            'whatsapp' => Landing::whatsappUrl($message),
        ];

        $this->reset(['nombre', 'celular', 'fecha', 'tipo', 'paquete', 'lugar', 'mensaje', 'website']);
        $this->resetValidation();
        $this->sent = true;
    }

    public function sendAnother(): void
    {
        $this->sent = false;
        $this->result = [];
    }

    /**
     * @return array<int, string>
     */
    public function packages(): array
    {
        return [
            ...Landing::data()['packages']->pluck('name')->all(),
            config('landing.package_fallback'),
        ];
    }

    public function render(): View
    {
        return view('livewire.contact-form', [
            'eventTypes' => config('landing.event_types'),
            'packageOptions' => $this->packages(),
            'today' => today()->toDateString(),
        ]);
    }
}
