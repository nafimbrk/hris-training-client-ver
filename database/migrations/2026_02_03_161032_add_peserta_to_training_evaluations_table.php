<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('training_evaluations', function (Blueprint $table) {
            // Add evaluator ID fields
            $table->string('penilai_nik')->nullable()->after('nama_penilai');

            // Add participant fields
            $table->string('nama_peserta')->nullable()->after('komentar');
            $table->string('peserta_nik')->nullable()->after('nama_peserta');
            $table->string('departemen_peserta')->nullable()->after('peserta_nik');
            $table->string('jabatan_peserta')->nullable()->after('departemen_peserta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_evaluations', function (Blueprint $table) {
            $table->dropColumn([
                'penilai_nik',
                'nama_peserta',
                'peserta_nik',
                'departemen_peserta',
                'jabatan_peserta'
            ]);
        });
    }
};
