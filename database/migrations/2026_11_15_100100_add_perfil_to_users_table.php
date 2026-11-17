<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('dni', 8)->nullable();
            $table->string('telefono', 9)->nullable();
            $table->string('distrito')->nullable();
            $table->json('habilidades')->nullable();
            $table->string('disponibilidad')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['dni', 'telefono', 'distrito', 'habilidades', 'disponibilidad']);
        });
    }
};
