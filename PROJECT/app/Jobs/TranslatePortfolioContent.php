<?php

namespace App\Jobs;

use App\Services\PortfolioTranslator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TranslatePortfolioContent implements ShouldQueue
{
    use Queueable;

    public int $tries = 10;

    public array $backoff = [30, 60, 120, 300];

    public int $timeout = 600;

    public function __construct(public string $modelClass, public int $modelId) {}

    public function handle(PortfolioTranslator $translator): void
    {
        $model = $this->modelClass::find($this->modelId);
        if (! $model) {
            return;
        }

        $texts = [];
        foreach ($model->translationFields() as $field) {
            if (filled($model->getAttribute($field)) && blank($model->getAttribute($field.'_en'))) {
                $texts[$field] = $model->getAttribute($field);
            }
        }

        if ($texts === []) {
            return;
        }

        foreach ($translator->translate($texts) as $field => $translation) {
            $this->modelClass::query()
                ->whereKey($this->modelId)
                ->where($field, $texts[$field])
                ->whereNull($field.'_en')
                ->update([$field.'_en' => $translation]);
        }
    }
}
