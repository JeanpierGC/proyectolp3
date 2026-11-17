<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class ConstanciaController extends Controller
{
    // LISTADO: actividades en las que el voluntario asistió
    public function index(Request $request)
    {
        $constancias = $request->user()->constancias()->latest()->get();

        return view('voluntario.constancias.index', [
            'constancias' => $constancias,
            'totalHoras' => $constancias->sum('horas'),
        ]);
    }

    // CONSTANCIA: hoja lista para imprimir o guardar como PDF
    public function show(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->user_id === $request->user()->id, 403, 'Esta constancia no es tuya.');
        abort_unless($postulacion->asistio, 404);

        $postulacion->load('convocatoria.organizacion', 'voluntario');

        return view('voluntario.constancias.show', compact('postulacion'));
    }
}
