<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_instruction', function (Blueprint $table) {
            $table->id();
            $table->string('kelompok');
            $table->string('tempat');
            $table->date('tanggal');
            $table->time('waktu_dari');
            $table->time('waktu_sampai');
            $table->string('judul_pelatihan');
            $table->text('tujuan');
            $table->string('instruktur');
            $table->string('dipersiapkan_oleh');
            $table->string('disetujui_oleh');
            $table->json('participants')->nullable();
            $table->json('equipment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_instruction');
    }
};
