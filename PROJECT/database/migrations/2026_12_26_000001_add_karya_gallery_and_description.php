<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->json('galeri')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->longText('deskripsi_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('karya', function (Blueprint $table) {
            $table->dropColumn(['galeri', 'deskripsi', 'deskripsi_en']);
        });
    }
};
