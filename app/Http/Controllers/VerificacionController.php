<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use Illuminate\Http\Request;

class VerificacionController extends Controller
{
    /**
     * Página pública: cualquier persona escribe el código de una constancia y comprueba si es auténtica.
     *
     * @param  Request  $request  Datos de la petición (código opcional)
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $codigo = strtoupper(trim((string) $request->query('codigo')));
        $constancia = null;

        if ($codigo !== '') {
            $constancia = Postulacion::with(['voluntario', 'convocatoria.organizacion'])
                ->where('codigo_constancia', $codigo)->where('asistio', true)->first();
        }

        return view('verificar', ['codigo' => $codigo, 'constancia' => $constancia]);
    }
}
