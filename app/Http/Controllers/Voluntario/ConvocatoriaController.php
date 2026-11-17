<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\Request;

class ConvocatoriaController extends Controller
{
    // LISTADO: convocatorias abiertas, con búsqueda por texto y categoría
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

    // DETALLE: datos de la convocatoria y formulario para postular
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
