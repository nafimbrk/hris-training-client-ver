<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_program', function (Blueprint $table) {
            $table->id();
            $table->string('training_title');
            $table->string('department');
            $table->enum('type', ['INTERNAL', 'EKSTERNAL']);
            $table->string('location');
            $table->date('training_date');
            $table->date('evaluation_date');
            $table->enum('status_training', ['P', 'A', 'R'])->default('P');
            $table->text('remarks')->nullable();
            $table->json('participants')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_program');
    }
};
