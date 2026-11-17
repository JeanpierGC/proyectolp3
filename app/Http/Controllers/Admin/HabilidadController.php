<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habilidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabilidadController extends Controller
{
    // LISTADO + FORMULARIO: catálogo de habilidades
    public function index()
    {
        return view('admin.habilidades', [
            'habilidades' => Habilidad::orderBy('categoria')->orderBy('nombre')->get(),
            'categorias' => Habilidad::CATEGORIAS,
        ]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:60', 'unique:habilidades,nombre'],
            'categoria' => ['required', Rule::in(Habilidad::CATEGORIAS)],
        ], ['nombre.unique' => 'Esa habilidad ya existe en el catálogo.'], ['nombre' => 'nombre de la habilidad', 'categoria' => 'categoría']);

        Habilidad::create($datos);

        return back()->with('ok', 'La habilidad "'.$datos['nombre'].'" se agregó al catálogo.');
    }

    public function destroy(Habilidad $habilidad)
    {
        $habilidad->delete();

        return back()->with('ok', 'La habilidad "'.$habilidad->nombre.'" se eliminó del catálogo.');
    }
}
