<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convocatorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacion_id')->constrained('users')->cascadeOnDelete();
            $table->string('titulo');
            $table->text('descripcion');
            $table->string('categoria');
            $table->string('lugar');
            $table->date('fecha');
            $table->unsignedInteger('cupos');
            $table->string('estado')->default('abierta'); // abierta | cerrada
            $table->timestamps();
        });

        Schema::create('postulaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('convocatoria_id')->constrained('convocatorias')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('motivo');
            $table->string('disponibilidad');
            $table->string('estado')->default('pendiente'); // pendiente | aprobada | rechazada
            $table->timestamps();

            // un voluntario no puede postular dos veces a la misma convocatoria
            $table->unique(['convocatoria_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulaciones');
        Schema::dropIfExists('convocatorias');
    }
};
