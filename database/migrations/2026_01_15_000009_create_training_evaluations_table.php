<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('judul_pelatihan');
            $table->string('nama_penilai');
            $table->string('departemen');
            $table->string('jabatan');
            $table->string('metode_evaluasi');
            $table->json('before_training')->default('[]');
            $table->json('after_training')->default('[]');
            $table->text('komentar')->nullable();
            $table->string('training_ulang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_evaluations');
    }
};
