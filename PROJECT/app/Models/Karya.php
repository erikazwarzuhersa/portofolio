<?php

namespace App\Models;

use App\Models\Concerns\HasPortfolioTranslations;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Karya extends Model
{
    use HasPortfolioTranslations;

    protected $table = 'karya';

    protected $fillable = [
        'layanan_id', 'judul', 'slug', 'peran', 'tahun', 'gambar', 'galeri', 'deskripsi', 'video', 'tautan',
        'judul_en', 'peran_en', 'deskripsi_en',
    ];

    protected array $translatedFields = ['judul', 'peran', 'deskripsi'];

    protected function casts(): array
    {
        return ['tahun' => 'integer', 'galeri' => 'array'];
    }

    public function imageUrls(): array
    {
        $images = $this->galeri ?: ($this->gambar ? [$this->gambar] : []);

        return array_values(array_map(
            fn (string $image) => Str::startsWith($image, ['https://', 'http://'])
                ? $image
                : Storage::disk('public')->url($image),
            array_filter($images),
        ));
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
