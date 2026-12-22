<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('preguntas', function (Blueprint $table) {
            $table->id();
            $table->string('texto');
            $table->enum('tipo', ['opcion', 'texto']);
            $table->text('sugerencia')->nullable();
            $table->boolean('activa')->default(true);
            $table->boolean('obligatoria')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('preguntas');
    }
};
