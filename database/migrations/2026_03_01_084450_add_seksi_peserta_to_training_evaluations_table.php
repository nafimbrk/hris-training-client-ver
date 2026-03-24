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
            $table->string('seksi_peserta')->nullable()->after('departemen_peserta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_evaluations', function (Blueprint $table) {
            $table->dropColumn('seksi_peserta');
        });
    }
};
