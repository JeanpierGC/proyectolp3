<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Los coordinadores pertenecen a una organización; la organización tiene una descripción
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('organizacion_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('descripcion')->nullable();
        });

        // Cada convocatoria tiene un coordinador asignado por su organización
        Schema::table('convocatorias', function (Blueprint $table) {
            $table->foreignId('coordinador_id')->nullable()->constrained('users')->nullOnDelete();
        });

        // Código público para verificar la constancia
        Schema::table('postulaciones', function (Blueprint $table) {
            $table->string('codigo_constancia', 12)->nullable()->unique();
        });

        // Notificaciones dentro de la plataforma
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('mensaje');
            $table->boolean('leida')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
        Schema::table('postulaciones', function (Blueprint $t) {
            $t->dropUnique(['codigo_constancia']);
            $t->dropColumn('codigo_constancia');
        });
        Schema::table('convocatorias', function (Blueprint $t) {
            $t->dropConstrainedForeignId('coordinador_id');
        });
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('organizacion_id');
            $t->dropColumn('descripcion');
        });
    }
};
