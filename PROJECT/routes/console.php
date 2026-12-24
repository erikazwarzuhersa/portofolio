<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\TranslatePortfolioContent;
use App\Models\Artikel;
use App\Models\Faq;
use App\Models\Karya;
use App\Models\Layanan;
use App\Models\Testimoni;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('portfolio:translate', function () {
    foreach ([Layanan::class, Karya::class, Testimoni::class, Faq::class, Artikel::class] as $class) {
        $class::query()->chunkById(100, function ($models) {
            foreach ($models as $model) {
                foreach ($model->translationFields() as $field) {
                    if (filled($model->getAttribute($field)) && blank($model->getAttribute($field.'_en'))) {
                        TranslatePortfolioContent::dispatch($model::class, $model->getKey());
                        break;
                    }
                }
            }
        });
    }

    $this->info('Konten yang belum diterjemahkan masuk ke antrean.');
})->purpose('Queue missing English portfolio translations');
