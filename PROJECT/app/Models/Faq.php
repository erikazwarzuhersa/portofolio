<?php

namespace App\Models;

use App\Models\Concerns\HasPortfolioTranslations;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasPortfolioTranslations;

    protected array $translatedFields = ['pertanyaan', 'jawaban'];

    protected $table = 'faqs';

    protected $fillable = ['pertanyaan', 'jawaban', 'pertanyaan_en', 'jawaban_en'];
}
