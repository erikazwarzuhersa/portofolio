<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layanan_id')->constrained('layanan')->restrictOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('peran');
            $table->unsignedSmallInteger('tahun');
            $table->text('gambar')->nullable();
            $table->text('video')->nullable();
            $table->text('tautan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karya');
    }
};
