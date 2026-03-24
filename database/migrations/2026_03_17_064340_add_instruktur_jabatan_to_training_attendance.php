<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('training_attendance', function (Blueprint $table) {
            $table->string('instruktur_jabatan')->nullable()->after('instruktur');
        });
    }

    public function down(): void
    {
        Schema::table('training_attendance', function (Blueprint $table) {
            $table->dropColumn('instruktur_jabatan');
        });
    }
};
