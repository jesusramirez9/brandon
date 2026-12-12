<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Media;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Ajustes')]
class Settings extends Component
{
    use InteractsWithPanel, WithFileUploads;

    /** @var array<string, string|null> */
    public array $values = [];

    /** @var TemporaryUploadedFile|null */
    public $uploadLogo = null;

    public function mount(): void
    {
        $stored = Setting::pluck('value', 'key')->all();

        foreach ($this->fields() as $key => $field) {
            $this->values[$key] = $stored[$key] ?? config("landing.settings.$key");
        }
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    protected function fields(): array
    {
        $fields = [];

        foreach ((array) config('landing.settings_groups') as $group) {
            foreach ($group as $key => $field) {
                $fields[(string) $key] = [(string) $field[0], (string) $field[1]];
            }
        }

        return $fields;
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $rules = [];

        foreach ($this->fields() as $key => [$label, $type]) {
            $rules["values.$key"] = match ($type) {
                'email' => 'nullable|email|max:120',
                'url' => 'nullable|url|max:255',
                'textarea' => 'nullable|string|max:2000',
                'logo' => 'nullable|string|max:255',
                default => 'nullable|string|max:255',
            };
        }

        $rules['uploadLogo'] = 'nullable|file|mimes:svg,png,webp|max:2048';
        $rules['values.artist_name'] = 'required|string|max:60';
        $rules['values.whatsapp'] = ['required', 'regex:/^51\s?9[\d\s]{8,10}$/'];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'values.whatsapp.regex' => 'Usa el formato 51 + celular de 9 dígitos (ej. 51912144739).',
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return collect($this->fields())->mapWithKeys(fn ($f, $key) => ["values.$key" => mb_strtolower($f[0])])->all() + ['uploadLogo' => 'logo'];
    }

    public function updatedUploadLogo(): void
    {
        $this->validateOnly('uploadLogo');
        $this->dirty = true;
    }

    public function removeLogo(): void
    {
        $this->uploadLogo = null;
        $this->values['sponsor_logo'] = '';
        $this->dirty = true;
    }

    public function publish(): void
    {
        $this->validate();

        $this->values['whatsapp'] = preg_replace('/\D/', '', (string) $this->values['whatsapp']);

        if ($this->uploadLogo) {
            $old = Setting::where('key', 'sponsor_logo')->value('value');
            Media::deleteUploadedFile($old);
            $this->values['sponsor_logo'] = 'storage/'.$this->uploadLogo->store('media/sponsor', 'public');
            $this->uploadLogo = null;
        }

        DB::transaction(function () {
            foreach ($this->fields() as $key => $field) {
                Setting::updateOrCreate(['key' => $key], ['value' => $this->values[$key] ?? null]);
            }
        });

        $this->published();
    }

    public function render(): View
    {
        return view('livewire.admin.settings', ['groups' => config('landing.settings_groups')]);
    }
}
