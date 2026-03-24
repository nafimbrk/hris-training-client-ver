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
        Schema::table('training_records', function (Blueprint $table) {
            // Drop unique constraint first
            $table->dropUnique(['no_training']);

            // Make no_training nullable
            $table->string('no_training')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('training_records', function (Blueprint $table) {
            // Make no_training required and unique again
            $table->string('no_training')->nullable(false)->unique()->change();
        });
    }
};
