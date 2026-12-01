<?php

namespace Database\Seeders;

use App\Models\Convocatoria;
use App\Models\Habilidad;
use App\Models\Notificacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConvocatoriaSeeder extends Seeder
{
    /** Datos de prueba para demostrar el módulo del voluntario. */
    public function run(): void
    {
        $huallaga = User::where('email', 'organizacion@voluntared.test')->first();

        $huallaga->update(['ruc' => '20601234567', 'estado_validacion' => 'validada']);

        $amarilis = User::updateOrCreate(
            ['email' => 'amarilis@voluntared.test'],
            ['name' => 'Asociación Amarilis Verde', 'rol' => 'organizacion', 'password' => 'password', 'ruc' => '20609876543', 'estado_validacion' => 'validada']
        );
        $olla = User::updateOrCreate(
            ['email' => 'olla@voluntared.test'],
            ['name' => 'Olla Común Esperanza', 'rol' => 'organizacion', 'password' => 'password', 'ruc' => '20607418529', 'estado_validacion' => 'validada']
        );

        // Organizaciones que el administrador todavía debe validar
        foreach ([['sanpedro@voluntared.test', 'Grupo Juvenil San Pedro', '20604561230'], ['pillco@voluntared.test', 'Colectivo Pillco Verde', '20605550011']] as [$correo, $nombre, $ruc]) {
            User::updateOrCreate(['email' => $correo], ['name' => $nombre, 'rol' => 'organizacion', 'password' => 'password', 'ruc' => $ruc, 'estado_validacion' => 'pendiente']);
        }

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

        // Otros voluntarios con postulaciones pendientes (para que el coordinador las evalúe)
        foreach ([['rosa@voluntared.test', 'Rosa Cóndor Díaz', '73456789'], ['miguel@voluntared.test', 'Miguel Torres Alva', '72345678']] as $i => [$correo, $nombre, $dni]) {
            $v = User::updateOrCreate(['email' => $correo], ['name' => $nombre, 'rol' => 'voluntario', 'password' => 'password', 'dni' => $dni, 'telefono' => '98765432'.$i, 'distrito' => 'Huánuco', 'habilidades' => ['Enseñanza'], 'disponibilidad' => 'Tardes']);
            foreach ([$creadas[1], $creadas[3]] as $c) {
                Postulacion::updateOrCreate(['convocatoria_id' => $c->id, 'user_id' => $v->id], ['motivo' => 'Quiero participar y aportar con mi tiempo libre.', 'disponibilidad' => 'Tardes', 'estado' => 'pendiente']);
            }
        }

        // Actividad ya finalizada, con asistencia registrada: sirve para probar las constancias
        $abrigo = Convocatoria::updateOrCreate(
            ['titulo' => 'Campaña de abrigo (finalizada)'],
            [
                'organizacion_id' => $olla->id, 'categoria' => 'Ayuda social', 'lugar' => 'Ambo',
                'fecha' => now()->subDays(10)->toDateString(), 'cupos' => 20, 'estado' => 'finalizada',
                'descripcion' => 'Entrega de abrigo a familias de zonas altas.',
            ]
        );
        if ($lucia) {
            Postulacion::updateOrCreate(
                ['convocatoria_id' => $abrigo->id, 'user_id' => $lucia->id],
                ['motivo' => 'Quiero ayudar a las familias con frío.', 'disponibilidad' => 'Fines de semana', 'estado' => 'aprobada', 'asistio' => true, 'horas' => 6, 'codigo_constancia' => 'ABRIGO2026']
            );
        }

        // Actividad de hoy con voluntarios ya aprobados: sirve para registrar asistencia
        $taller = Convocatoria::updateOrCreate(
            ['titulo' => 'Taller de reciclaje (hoy)'],
            [
                'organizacion_id' => $huallaga->id, 'categoria' => 'Medio ambiente', 'lugar' => 'Plaza de Armas de Huánuco',
                'fecha' => now()->toDateString(), 'cupos' => 15, 'estado' => 'abierta',
                'descripcion' => 'Taller para enseñar a separar residuos a las familias del centro.',
            ]
        );
        foreach (['rosa@voluntared.test', 'miguel@voluntared.test'] as $correo) {
            $v = User::where('email', $correo)->first();
            Postulacion::updateOrCreate(['convocatoria_id' => $taller->id, 'user_id' => $v->id], ['motivo' => 'Me interesa cuidar el ambiente.', 'disponibilidad' => 'Mañanas', 'estado' => 'aprobada']);
        }

        // Cada organización tiene su coordinador y lo asigna a sus convocatorias
        $coordinadores = [
            [$huallaga, 'coordinador@voluntared.test'],
            [$amarilis, 'coordinadora.amarilis@voluntared.test'],
            [$olla, 'coordinadora.olla@voluntared.test'],
        ];
        foreach ($coordinadores as [$org, $correo]) {
            $coordinador = User::updateOrCreate(
                ['email' => $correo],
                ['name' => $correo === 'coordinador@voluntared.test' ? 'Carlos Coordinador' : 'Coordinadora de '.$org->name, 'rol' => 'coordinador', 'password' => 'password', 'organizacion_id' => $org->id]
            );
            Convocatoria::where('organizacion_id', $org->id)->update(['coordinador_id' => $coordinador->id]);
        }

        // Avisos de ejemplo
        if ($lucia) {
            Notificacion::firstOrCreate(['user_id' => $lucia->id, 'mensaje' => 'Tu postulación a "Limpieza del río Huallaga" fue aprobada.']);
            Notificacion::firstOrCreate(['user_id' => $lucia->id, 'mensaje' => 'Ya puedes descargar tu constancia de "Campaña de abrigo (finalizada)".']);
        }

        // Catálogo de habilidades
        foreach ([['Primeros auxilios', 'Salud'], ['Enseñanza', 'Educación'], ['Reforestación', 'Medio ambiente'], ['Fotografía', 'Comunicación'], ['Cocina', 'Otros']] as [$nombre, $cat]) {
            Habilidad::updateOrCreate(['nombre' => $nombre], ['categoria' => $cat]);
        }
    }
}
