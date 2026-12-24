<?php

namespace App\Models;

use App\Models\Concerns\HasPortfolioTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    use HasPortfolioTranslations;

    protected array $translatedFields = ['nama', 'deskripsi'];

    protected $table = 'layanan';

    protected $fillable = ['nama', 'deskripsi', 'urutan', 'nama_en', 'deskripsi_en'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    public function karya(): HasMany
    {
        return $this->hasMany(Karya::class, 'layanan_id');
    }

    public function pesan(): HasMany
    {
        return $this->hasMany(Pesan::class, 'layanan_id');
    }
}
