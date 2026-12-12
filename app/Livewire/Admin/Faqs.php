<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\InteractsWithPanel;
use App\Models\Faq;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Preguntas')]
class Faqs extends Component
{
    use InteractsWithPanel;

    /** @var array<int, array{id: int|null, question: string, answer: string}> */
    #[Validate([
        'faqs' => 'array',
        'faqs.*.question' => 'required|string|max:160',
        'faqs.*.answer' => 'required|string|max:1000',
    ], message: [
        'faqs.*.question.required' => 'Escribe la pregunta.',
        'faqs.*.answer.required' => 'Escribe la respuesta.',
    ])]
    public array $faqs = [];

    public function mount(): void
    {
        $this->faqs = Faq::orderBy('order')->get(['id', 'question', 'answer'])->toArray();
    }

    public function add(): void
    {
        $this->faqs[] = ['id' => null, 'question' => '', 'answer' => ''];
        $this->dirty = true;
    }

    public function remove(int $index): void
    {
        unset($this->faqs[$index]);
        $this->faqs = array_values($this->faqs);
        $this->dirty = true;
    }

    public function moveFaq(int $index, int $direction): void
    {
        $this->faqs = $this->move($this->faqs, $index, $direction);
    }

    public function publish(): void
    {
        $this->validate();

        DB::transaction(function () {
            $keep = [];

            foreach (array_values($this->faqs) as $order => $data) {
                $faq = Faq::updateOrCreate(['id' => $data['id']], [
                    'question' => trim($data['question']),
                    'answer' => trim($data['answer']),
                    'order' => $order,
                ]);
                $keep[] = $faq->id;
                $this->faqs[$order]['id'] = $faq->id;
            }

            Faq::whereNotIn('id', $keep)->get()->each->delete();
        });

        $this->published();
    }

    public function render(): View
    {
        return view('livewire.admin.faqs');
    }
}
