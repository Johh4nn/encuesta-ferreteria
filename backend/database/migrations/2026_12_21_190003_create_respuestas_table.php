<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('envio_id')->constrained('envios')->cascadeOnDelete();
            $table->foreignId('pregunta_id')->constrained('preguntas')->restrictOnDelete();
            $table->string('pregunta_texto');
            $table->text('valor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
