<?php

namespace App\Models\Concerns;

use App\Jobs\TranslatePortfolioContent;

trait HasPortfolioTranslations
{
    public static function bootHasPortfolioTranslations(): void
    {
        static::saving(function ($model) {
            foreach ($model->translationFields() as $field) {
                if ($model->isDirty($field) && ! $model->isDirty($field.'_en')) {
                    $model->setAttribute($field.'_en', null);
                }
            }
        });

        static::saved(function ($model) {
            if (! config('portfolio.translation.enabled')) {
                return;
            }

            foreach ($model->translationFields() as $field) {
                if (filled($model->getAttribute($field)) && blank($model->getAttribute($field.'_en'))) {
                    TranslatePortfolioContent::dispatch($model::class, $model->getKey())->afterCommit();

                    return;
                }
            }
        });
    }

    public function translationFields(): array
    {
        return $this->translatedFields ?? [];
    }

    public function localized(string $attribute): ?string
    {
        if (app()->isLocale('en')) {
            $translation = $this->getAttribute($attribute.'_en');

            if ($translation !== null && $translation !== '') {
                return $translation;
            }
        }

        return $this->getAttribute($attribute);
    }
}
