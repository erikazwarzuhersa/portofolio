<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $columns = [
        'layanan' => ['nama_en', 'deskripsi_en'],
        'karya' => ['judul_en', 'peran_en'],
        'testimoni' => ['isi_en'],
        'faqs' => ['pertanyaan_en', 'jawaban_en'],
        'artikel' => ['judul_en', 'isi_en'],
    ];

    public function up(): void
    {
        foreach ($this->columns as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    $table->longText($column)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->columns as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
