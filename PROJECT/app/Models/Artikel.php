<?php

namespace App\Models;

use App\Models\Concerns\HasPortfolioTranslations;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasPortfolioTranslations;

    protected array $translatedFields = ['judul', 'isi'];

    protected $table = 'artikel';

    protected $fillable = ['judul', 'slug', 'isi', 'tanggal', 'judul_en', 'isi_en'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}
