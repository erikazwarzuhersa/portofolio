<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimoni extends Model
{
    protected $table = 'testimoni';

    protected $fillable = ['karya_id', 'nama', 'isi', 'izin_tampil'];

    protected function casts(): array
    {
        return ['izin_tampil' => 'boolean'];
    }

    public function karya(): BelongsTo
    {
        return $this->belongsTo(Karya::class, 'karya_id');
    }
}
