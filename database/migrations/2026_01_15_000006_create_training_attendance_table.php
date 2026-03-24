<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_attendance', function (Blueprint $table) {
            $table->id();
            $table->string('kelompok');
            $table->string('tempat');
            $table->date('tanggal');
            $table->time('waktu_dari');
            $table->time('waktu_sampai');
            $table->string('topik');
            $table->string('instruktur');
            $table->text('remarks')->nullable();
            $table->json('participants')->default('[]');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_attendance');
    }
};
