<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    /**
     * Convocatorias abiertas, con búsqueda por texto y categoría.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $convocatorias = Convocatoria::abiertas()
            ->with('organizacion')
            ->buscar($request->query('texto'), $request->query('categoria'))
            ->orderBy('fecha')
            ->get();

        return view('voluntario.convocatorias.index', [
            'convocatorias' => $convocatorias,
            'categorias' => Convocatoria::CATEGORIAS,
            'texto' => $request->query('texto'),
            'categoria' => $request->query('categoria'),
        ]);
    }

    /**
     * Datos de la convocatoria y formulario para postular.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\View\View
     */
    public function show(Request $request, Convocatoria $convocatoria)
    {
        $convocatoria->load('organizacion');

        return view('voluntario.convocatorias.show', [
            'convocatoria' => $convocatoria,
            'yaPostulo' => $convocatoria->postulaciones()->where('user_id', $request->user()->id)->exists(),
            'disponibilidades' => Postulacion::DISPONIBILIDADES,
        ]);
    }
}
