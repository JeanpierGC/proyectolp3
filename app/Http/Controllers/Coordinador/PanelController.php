<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function dashboard()
    {
        $resumen = [
            ['titulo' => 'Convocatorias a mi cargo', 'valor' => 1],
            ['titulo' => 'Postulaciones pendientes', 'valor' => 8],
            ['titulo' => 'Voluntarios aprobados', 'valor' => 22],
            ['titulo' => 'Cupos disponibles', 'valor' => 8],
        ];

        return view('coordinador.dashboard', compact('resumen'));
    }

    // TABLA: postulaciones por evaluar
    public function postulaciones()
    {
        $postulaciones = [
            ['id' => 1, 'voluntario' => 'Lucía Ramos Quispe', 'dni' => '71234567', 'habilidades' => 'Primeros auxilios', 'fecha' => '2026-11-05', 'estado' => 'Pendiente'],
            ['id' => 2, 'voluntario' => 'Miguel Torres Alva', 'dni' => '72345678', 'habilidades' => 'Fotografía', 'fecha' => '2026-11-05', 'estado' => 'Pendiente'],
            ['id' => 3, 'voluntario' => 'Rosa Cóndor Díaz', 'dni' => '73456789', 'habilidades' => 'Enseñanza', 'fecha' => '2026-11-06', 'estado' => 'Aprobada'],
            ['id' => 4, 'voluntario' => 'Jorge Mendoza León', 'dni' => '74567890', 'habilidades' => 'Reforestación', 'fecha' => '2026-11-06', 'estado' => 'Rechazada'],
        ];

        return view('coordinador.postulaciones', compact('postulaciones'));
    }

    // FORMULARIO + TABLA: registrar asistencia
    public function asistencia()
    {
        $voluntarios = [
            ['id' => 1, 'nombre' => 'Rosa Cóndor Díaz', 'dni' => '73456789'],
            ['id' => 2, 'nombre' => 'Lucía Ramos Quispe', 'dni' => '71234567'],
            ['id' => 3, 'nombre' => 'Pedro Huamán Rojas', 'dni' => '75678901'],
        ];

        return view('coordinador.asistencia', compact('voluntarios'));
    }

    public function guardarAsistencia(Request $request)
    {
        $request->validate([
            'fecha' => ['required', 'date', 'before_or_equal:today'],
            'horas' => ['required', 'integer', 'min:1', 'max:12'],
        ], [], ['fecha' => 'fecha de la actividad', 'horas' => 'horas de la actividad']);

        return back()->withInput()->with('ok', 'Datos válidos. En el siguiente hito la asistencia se guardará en la base de datos.');
    }
}
