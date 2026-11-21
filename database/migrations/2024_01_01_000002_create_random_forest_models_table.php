<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('random_forest_models', function (Blueprint $table) {
            $table->id();
            $table->string('nama_model');
            $table->integer('jumlah_pohon');
            $table->integer('jumlah_fitur'); // m = sqrt(p)
            $table->json('model_data');      // JSON serialized forest
            $table->decimal('akurasi_training', 5, 2)->nullable();
            $table->decimal('akurasi_testing', 5, 2)->nullable();
            $table->integer('jumlah_data_training');
            $table->integer('jumlah_data_testing');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('random_forest_models');
    }
};
