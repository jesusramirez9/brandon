<?php

namespace Tests\Feature;

use App\Livewire\Agenda;
use App\Livewire\ContactForm;
use App\Mail\NuevaSolicitud;
use App\Models\BookingRequest;
use App\Models\Show;
use Database\Seeders\LandingContentSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, LandingContentSeeder::class]);
        RateLimiter::clear('booking-request:127.0.0.1');
    }

    public function test_landing_renders_all_sections_from_database(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Brandon Moreno · Contratos de cumbia en vivo', false)
            ->assertSee('lang="es"', false)
            ->assertSee('Tu fiesta, en cumbia')
            ->assertSee('Grupo Néctar')
            ->assertSee('Show completo')
            ->assertSee('Más pedido')
            ->assertSee('¿Cuánto dura el show?')
            ->assertSee('https://wa.me/51912144739', false)
            ->assertSee('"@type":"FAQPage"', false)
            ->assertSee('"sponsor":{"@type":"Organization"', false)
            ->assertSee('https://trepstom.com', false);
    }

    public function test_contact_form_stores_request_and_queues_mail(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('nombre', 'Ana Pérez')
            ->set('celular', '987 654 321')
            ->set('fecha', today()->addMonth()->toDateString())
            ->set('tipo', 'Cumpleaños')
            ->set('paquete', 'Serenata')
            ->set('lugar', 'Miraflores')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true)
            ->assertDispatched('lead-generated')
            ->assertSee('¡Solicitud enviada!')
            ->assertSee('Gracias, Ana Pérez');

        $this->assertDatabaseHas('booking_requests', ['name' => 'Ana Pérez', 'phone' => '987654321', 'status' => 'nueva']);

        Mail::assertQueued(NuevaSolicitud::class, fn ($mail) => $mail->hasTo('correo-del-cliente@gmail.com')
            && $mail->envelope()->subject === 'Nueva solicitud: Cumpleaños – Ana Pérez');
    }

    public function test_contact_form_validates_phone(): void
    {
        Livewire::test(ContactForm::class)
            ->set('celular', '812345678')
            ->assertHasErrors(['celular'])
            ->assertSee('Celular de 9 dígitos, empieza con 9.');
    }

    public function test_honeypot_does_not_store(): void
    {
        Livewire::test(ContactForm::class)
            ->set('website', 'spam')
            ->set('nombre', 'Bot')
            ->call('submit')
            ->assertSet('sent', true);

        $this->assertDatabaseCount('booking_requests', 0);
    }

    public function test_rate_limit_three_per_ten_minutes(): void
    {
        Mail::fake();

        foreach (range(1, 4) as $i) {
            $component = Livewire::test(ContactForm::class)
                ->set('nombre', "Cliente $i")
                ->set('celular', '912345678')
                ->set('tipo', 'Otro')
                ->set('paquete', 'No sé aún')
                ->call('submit');
        }

        $component->assertHasErrors(['form']);
        $this->assertSame(3, BookingRequest::count());
    }

    public function test_package_buttons_preselect_package(): void
    {
        Livewire::test(ContactForm::class)
            ->dispatch('select-package', package: 'Show completo')
            ->assertSet('paquete', 'Show completo');
    }

    public function test_agenda_only_shows_published(): void
    {
        Show::create(['title' => 'Noche pública', 'date' => today()->addDays(2), 'time' => '20:00', 'venue' => 'Local', 'city' => 'Lima', 'is_published' => true]);
        Show::create(['title' => 'Show oculto', 'date' => today()->addDays(3), 'time' => '20:00', 'venue' => 'Local', 'city' => 'Lima', 'is_published' => false]);

        $component = Livewire::test(Agenda::class);

        if (today()->addDays(2)->month !== today()->month) {
            $component->call('nextMonth');
        }

        $component->assertSee('Noche pública')->assertDontSee('Show oculto');

        $this->get('/')->assertSee('"@type":"MusicEvent"', false);
    }
}
