<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('random_forest_model_id')->constrained('random_forest_models')->onDelete('cascade');
            $table->integer('usia_menikah');
            $table->string('pendidikan');
            $table->string('pekerjaan');
            $table->string('pendapatan');
            $table->string('hasil_prediksi')->comment('Cerai atau Tidak Cerai');
            $table->decimal('confidence', 5, 2)->nullable()->comment('Persentase keyakinan 0-100');
            $table->json('voting_detail')->nullable()->comment('Detail voting tiap pohon');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
