<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikel';

    protected $fillable = ['judul', 'slug', 'isi', 'tanggal'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}
