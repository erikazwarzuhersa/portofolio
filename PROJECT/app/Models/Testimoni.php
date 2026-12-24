<?php

namespace App\Models;

use App\Models\Concerns\HasPortfolioTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimoni extends Model
{
    use HasPortfolioTranslations;

    protected array $translatedFields = ['isi'];

    protected $table = 'testimoni';

    protected $fillable = ['karya_id', 'nama', 'isi', 'izin_tampil', 'isi_en'];

    protected function casts(): array
    {
        return ['izin_tampil' => 'boolean'];
    }

    public function karya(): BelongsTo
    {
        return $this->belongsTo(Karya::class, 'karya_id');
    }
}
