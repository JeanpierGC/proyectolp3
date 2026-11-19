<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class ConstanciaController extends Controller
{
    /**
     * Actividades en las que el voluntario asistió.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $constancias = $request->user()->constancias()->latest()->get();

        return view('voluntario.constancias.index', [
            'constancias' => $constancias,
            'totalHoras' => $constancias->sum('horas'),
        ]);
    }

    /**
     * Hoja lista para imprimir o guardar como PDF.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Postulacion  $postulacion  Postulación seleccionada
     * @return \Illuminate\View\View
     */
    public function show(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->user_id === $request->user()->id, 403, 'Esta constancia no es tuya.');
        abort_unless($postulacion->asistio, 404);

        $postulacion->load('convocatoria.organizacion', 'voluntario');

        return view('voluntario.constancias.show', compact('postulacion'));
    }
}
