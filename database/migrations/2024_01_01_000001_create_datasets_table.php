<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->integer('usia_menikah'); // usia saat menikah
            $table->string('pendidikan');    // SD, SMP, SMA, D3, S1, S2/S3
            $table->string('pekerjaan');     // Bekerja, Tidak Bekerja
            $table->string('pendapatan');    // Rendah, Sedang, Tinggi
            $table->string('status_pernikahan'); // Cerai, Tidak Cerai (label/target)
            $table->string('jenis_data');    // 'training' atau 'testing'
            $table->string('sumber')->nullable(); // 'manual' atau 'import'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
