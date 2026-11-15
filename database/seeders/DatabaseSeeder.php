<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Usuarios de prueba: uno por cada tipo de usuario.
     * Contraseña de todos: password (solo para pruebas).
     */
    public function run(): void
    {
        $usuarios = [
            ['name' => 'Admin VoluntaRed',   'email' => 'admin@voluntared.test',        'rol' => 'admin'],
            ['name' => 'ONG Huallaga Limpio', 'email' => 'organizacion@voluntared.test', 'rol' => 'organizacion'],
            ['name' => 'Carlos Coordinador', 'email' => 'coordinador@voluntared.test',  'rol' => 'coordinador'],
            ['name' => 'Lucia Voluntaria',   'email' => 'voluntario@voluntared.test',   'rol' => 'voluntario'],
        ];

        foreach ($usuarios as $datos) {
            User::updateOrCreate(
                ['email' => $datos['email']],
                $datos + ['password' => 'password'] // el modelo la encripta (cast hashed)
            );
        }

        $this->call(ConvocatoriaSeeder::class);
    }
}
