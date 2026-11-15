<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function dashboard()
    {
        $resumen = [
            ['titulo' => 'Convocatorias activas', 'valor' => 2],
            ['titulo' => 'Postulaciones recibidas', 'valor' => 47],
            ['titulo' => 'Coordinadores registrados', 'valor' => 3],
            ['titulo' => 'Constancias emitidas', 'valor' => 85],
        ];

        return view('organizacion.dashboard', compact('resumen'));
    }

    // TABLA: convocatorias de la organización
    public function convocatorias()
    {
        $convocatorias = [
            ['id' => 1, 'titulo' => 'Limpieza del río Huallaga', 'fecha' => '2026-11-21', 'lugar' => 'Ribera del río Huallaga', 'cupos' => 30, 'postulantes' => 41, 'estado' => 'Publicada'],
            ['id' => 2, 'titulo' => 'Reforestación en Amarilis', 'fecha' => '2026-11-28', 'lugar' => 'Cerro de Amarilis', 'cupos' => 50, 'postulantes' => 18, 'estado' => 'Publicada'],
            ['id' => 3, 'titulo' => 'Campaña de abrigo', 'fecha' => '2026-10-10', 'lugar' => 'Ambo', 'cupos' => 20, 'postulantes' => 20, 'estado' => 'Finalizada'],
        ];

        return view('organizacion.convocatorias', compact('convocatorias'));
    }

    // FORMULARIO: publicar convocatoria
    public function crear()
    {
        return view('organizacion.crear');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'max:500'],
            'fecha' => ['required', 'date', 'after:today'],
            'hora' => ['required'],
            'lugar' => ['required', 'string', 'max:150'],
            'cupos' => ['required', 'integer', 'min:1', 'max:500'],
            'perfil' => ['nullable', 'string', 'max:200'],
        ], [], ['titulo' => 'título', 'descripcion' => 'descripción', 'fecha' => 'fecha', 'lugar' => 'lugar', 'cupos' => 'cupos']);

        return back()->withInput()->with('ok', 'Datos válidos. En el siguiente hito la convocatoria se guardará en la base de datos.');
    }
}
