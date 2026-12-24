<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['nama', 'deskripsi', 'urutan'];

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
