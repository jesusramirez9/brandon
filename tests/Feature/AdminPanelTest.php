<?php

namespace Tests\Feature;

use App\Livewire\Admin\BookingRequests;
use App\Livewire\Admin\Faqs;
use App\Livewire\Admin\MediaManager;
use App\Livewire\Admin\Packages;
use App\Livewire\Admin\Repertoire;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\ShowsManager;
use App\Models\BookingRequest;
use App\Models\Media;
use App\Models\Package;
use App\Models\Show;
use App\Models\User;
use App\Support\Landing;
use Database\Seeders\LandingContentSeeder;
use Database\Seeders\SettingsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SettingsSeeder::class, LandingContentSeeder::class]);
        $this->admin = User::factory()->create();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/agenda')->assertRedirect('/admin/login');
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_admin_can_log_in(): void
    {
        $this->post('/admin/login', ['email' => $this->admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');
    }

    public function test_every_admin_page_renders_with_noindex(): void
    {
        foreach (['/admin', '/admin/solicitudes', '/admin/agenda', '/admin/repertorio', '/admin/paquetes', '/admin/multimedia', '/admin/preguntas', '/admin/ajustes', '/admin/perfil'] as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk()->assertSee('noindex', false);
        }
    }

    public function test_requests_status_and_csv_export(): void
    {
        $request = BookingRequest::create(['name' => 'Luis', 'phone' => '912345678', 'event_type' => 'Bautizo', 'package' => 'Serenata']);

        $this->actingAs($this->admin);
        Livewire::test(BookingRequests::class)->call('setStatus', $request->id, 'contactado')->assertDispatched('toast');
        $this->assertSame('contactado', $request->fresh()->status);

        $csv = $this->get('/admin/solicitudes/exportar')->assertOk()->streamedContent();
        $this->assertStringContainsString('Luis', $csv);
    }

    public function test_shows_crud(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(ShowsManager::class)
            ->call('create')
            ->set('title', 'Gran baile')
            ->set('date', today()->addDays(5)->toDateString())
            ->set('time', '21:00')
            ->set('venue', 'Club')
            ->set('city', 'Lima')
            ->set('maps_url', 'no-es-url')
            ->call('save')
            ->assertHasErrors(['maps_url'])
            ->set('maps_url', '')
            ->call('save')
            ->assertHasNoErrors();

        $show = Show::firstOrFail();
        Livewire::test(ShowsManager::class)->call('togglePublished', $show->id);
        $this->assertFalse($show->fresh()->is_published);

        Livewire::test(ShowsManager::class)->call('delete', $show->id);
        $this->assertDatabaseCount('shows', 0);
    }

    public function test_repertoire_publish_updates_landing(): void
    {
        $this->actingAs($this->admin);
        Landing::data();

        Livewire::test(Repertoire::class)
            ->set('tributes.0.artist', 'Los Shapis')
            ->assertSet('dirty', true)
            ->call('addSong', 0)
            ->set('tributes.0.songs.3.title', 'El aguajal')
            ->call('publish')
            ->assertHasNoErrors()
            ->assertSet('dirty', false)
            ->assertDispatched('toast');

        $this->get('/')->assertSee('Los Shapis')->assertSee('El aguajal')->assertDontSee('Grupo Néctar');
    }

    public function test_only_one_featured_package(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(Packages::class)
            ->set('featured', 0)
            ->set('packages.0.price', 'S/ 500')
            ->call('publish')
            ->assertHasNoErrors();

        $this->assertSame(['Serenata'], Package::where('is_featured', true)->pluck('name')->all());
        $this->get('/')->assertSee('S/ 500');
    }

    public function test_faqs_and_settings_publish(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(Faqs::class)->call('add')->set('faqs.5.question', '¿Hacen shows virtuales?')->set('faqs.5.answer', 'Sí.')->call('publish')->assertHasNoErrors();
        Livewire::test(Settings::class)->set('values.live_day', 'sábados')->set('values.whatsapp', '51 999 888 777')->call('publish')->assertHasNoErrors();
        Livewire::test(Settings::class)->set('values.whatsapp', '123')->call('publish')->assertHasErrors(['values.whatsapp']);

        $this->get('/')->assertSee('¿Hacen shows virtuales?')->assertSee('Todos los sábados')->assertSee('https://wa.me/51999888777', false);
    }

    public function test_media_upload(): void
    {
        Storage::fake('media');
        $this->actingAs($this->admin);

        Livewire::test(MediaManager::class)
            ->set('upload', UploadedFile::fake()->image('foto.jpg', 900, 1600))
            ->set('uploadTitle', 'Nueva foto')
            ->set('uploadSection', 'galeria')
            ->call('saveUpload')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('media', ['title' => 'Nueva foto', 'type' => 'foto', 'section' => 'galeria']);
        $path = Media::where('title', 'Nueva foto')->value('path');
        $this->assertStringStartsWith('media/uploads/fotos/', $path);
        Storage::disk('media')->assertExists(str_replace('media/uploads/', '', $path));
    }
}
