<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConvocatoriaSeeder extends Seeder
{
    /** Datos de prueba para demostrar el módulo del voluntario. */
    public function run(): void
    {
        $huallaga = User::where('email', 'organizacion@voluntared.test')->first();

        $amarilis = User::updateOrCreate(
            ['email' => 'amarilis@voluntared.test'],
            ['name' => 'Asociación Amarilis Verde', 'rol' => 'organizacion', 'password' => 'password']
        );
        $olla = User::updateOrCreate(
            ['email' => 'olla@voluntared.test'],
            ['name' => 'Olla Común Esperanza', 'rol' => 'organizacion', 'password' => 'password']
        );

        $datos = [
            [$huallaga, 'Limpieza del río Huallaga', 'Medio ambiente', 'Ribera del río Huallaga, Huánuco', 6, 30, 'Jornada de recojo de residuos en la ribera. Se entregan guantes y bolsas; traer ropa cómoda y gorra.'],
            [$amarilis, 'Reforestación en Amarilis', 'Medio ambiente', 'Cerro de Amarilis', 13, 32, 'Siembra de plantones nativos con apoyo de la municipalidad. Se necesita gente para cargar agua y plantones.'],
            [$olla, 'Apoyo en olla común', 'Ayuda social', 'Pillco Marca', 20, 10, 'Ayuda en la preparación y reparto de almuerzos para familias del sector. Se empieza a las 9 de la mañana.'],
            [$huallaga, 'Reforzamiento escolar para niños', 'Educación', 'I.E. San Luis Gonzaga, Huánuco', 9, 12, 'Clases de refuerzo de matemática y comunicación para primaria, dos horas por sesión.'],
            [$olla, 'Campaña de salud en Las Moras', 'Salud', 'Posta de Las Moras', 16, 15, 'Apoyo en registro de pacientes y orientación en la campaña de salud preventiva.'],
            [$amarilis, 'Pintado de la plaza del barrio', 'Ayuda social', 'Plaza de Paucarbamba', 3, 2, 'Pintado de bancas y juegos de la plaza. Quedan pocos cupos.'],
        ];

        $creadas = [];
        foreach ($datos as [$org, $titulo, $categoria, $lugar, $dias, $cupos, $descripcion]) {
            $creadas[] = Convocatoria::updateOrCreate(
                ['titulo' => $titulo],
                [
                    'organizacion_id' => $org->id,
                    'categoria' => $categoria,
                    'lugar' => $lugar,
                    'fecha' => now()->addDays($dias)->toDateString(),
                    'cupos' => $cupos,
                    'descripcion' => $descripcion,
                    'estado' => 'abierta',
                ]
            );
        }

        // Una convocatoria cerrada, para probar la regla de convocatoria no disponible
        Convocatoria::updateOrCreate(
            ['titulo' => 'Maratón de lectura (cerrada)'],
            [
                'organizacion_id' => $huallaga->id,
                'categoria' => 'Educación',
                'lugar' => 'Biblioteca municipal',
                'fecha' => now()->addDays(5)->toDateString(),
                'cupos' => 10,
                'descripcion' => 'Convocatoria cerrada por la organización.',
                'estado' => 'cerrada',
            ]
        );

        // La voluntaria de prueba ya tiene una postulación aprobada
        $lucia = User::where('email', 'voluntario@voluntared.test')->first();
        if ($lucia) {
            Postulacion::updateOrCreate(
                ['convocatoria_id' => $creadas[0]->id, 'user_id' => $lucia->id],
                ['motivo' => 'Vivo cerca del río y quiero ayudar a mantenerlo limpio.', 'disponibilidad' => 'Fines de semana', 'estado' => 'aprobada']
            );
        }
    }
}
