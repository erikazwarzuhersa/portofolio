<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Karya extends Model
{
    protected $table = 'karya';

    protected $fillable = [
        'layanan_id', 'judul', 'slug', 'peran', 'tahun', 'gambar', 'video', 'tautan',
    ];

    protected function casts(): array
    {
        return ['tahun' => 'integer'];
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function testimoni(): HasMany
    {
        return $this->hasMany(Testimoni::class, 'karya_id');
    }
}
