<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $indonesian = trans('portfolio.defaults.services', [], 'id');
        $english = trans('portfolio.defaults.services', [], 'en');

        foreach ($indonesian as $index => [$nama, $deskripsi]) {
            Layanan::firstOrCreate(
                ['nama' => $nama],
                [
                    'deskripsi' => $deskripsi,
                    'urutan' => $index + 1,
                    'nama_en' => $english[$index][0],
                    'deskripsi_en' => $english[$index][1],
                ],
            );
        }
    }
}
