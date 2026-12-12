<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Media;
use App\Models\Package;
use App\Models\Tribute;
use Illuminate\Database\Seeder;

class LandingContentSeeder extends Seeder
{
    /**
     * Contenido inicial de la landing. Cada bloque se carga solo si su tabla está vacía.
     */
    public function run(): void
    {
        if (Tribute::doesntExist()) {
            $order = 0;
            foreach (config('landing.repertoire') as $artist => $songs) {
                $tribute = Tribute::create(['artist' => $artist, 'order' => $order++]);
                foreach (array_values($songs) as $i => $title) {
                    $tribute->songs()->create(['title' => $title, 'order' => $i]);
                }
            }
        }

        if (Package::doesntExist()) {
            foreach (config('landing.packages') as $i => $package) {
                Package::create($package + ['order' => $i]);
            }
        }

        if (Faq::doesntExist()) {
            foreach (config('landing.faqs') as $i => [$question, $answer]) {
                Faq::create(['question' => $question, 'answer' => $answer, 'order' => $i]);
            }
        }

        if (Media::doesntExist()) {
            foreach (config('landing.media') as $i => $media) {
                Media::create($media + ['order' => $i, 'is_visible' => true]);
            }
        }
    }
}
