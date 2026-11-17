<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Datos de la organización y estado de su validación por el administrador
        Schema::table('users', function (Blueprint $table) {
            $table->string('ruc', 11)->nullable();
            $table->string('estado_validacion')->default('validada'); // pendiente | validada | rechazada
        });

        // Asistencia del voluntario aprobado (la registra el coordinador)
        Schema::table('postulaciones', function (Blueprint $table) {
            $table->boolean('asistio')->nullable();
            $table->unsignedTinyInteger('horas')->nullable();
        });

        // Catálogo de habilidades que administra el administrador
        Schema::create('habilidades', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->string('categoria');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habilidades');
        Schema::table('postulaciones', fn (Blueprint $t) => $t->dropColumn(['asistio', 'horas']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['ruc', 'estado_validacion']));
    }
};
