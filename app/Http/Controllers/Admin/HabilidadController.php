<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Habilidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabilidadController extends Controller
{
    /**
     * Catálogo de habilidades.
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('admin.habilidades', [
            'habilidades' => Habilidad::orderBy('categoria')->orderBy('nombre')->get(),
            'categorias' => Habilidad::CATEGORIAS,
        ]);
    }

    /**
     * Valida y guarda una habilidad nueva en el catálogo.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:60', 'unique:habilidades,nombre'],
            'categoria' => ['required', Rule::in(Habilidad::CATEGORIAS)],
        ], ['nombre.unique' => 'Esa habilidad ya existe en el catálogo.'], ['nombre' => 'nombre de la habilidad', 'categoria' => 'categoría']);

        Habilidad::create($datos);

        return back()->with('ok', 'La habilidad "'.$datos['nombre'].'" se agregó al catálogo.');
    }

    /**
     * Elimina una habilidad del catálogo.
     *
     * @param  Habilidad  $habilidad  Habilidad seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Habilidad $habilidad)
    {
        $habilidad->delete();

        return back()->with('ok', 'La habilidad "'.$habilidad->nombre.'" se eliminó del catálogo.');
    }
}
