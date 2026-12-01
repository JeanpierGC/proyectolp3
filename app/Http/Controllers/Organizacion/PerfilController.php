<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    /**
     * Muestra el perfil de la organización con sus datos guardados.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function edit(Request $request)
    {
        return view('organizacion.perfil', ['organizacion' => $request->user()]);
    }

    /**
     * Valida y guarda los datos de contacto y la descripción (el RUC no se edita).
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'telefono' => ['nullable', 'digits:9'],
            'distrito' => ['nullable', 'string', 'max:60'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ], ['telefono.digits' => 'El teléfono debe tener 9 dígitos.'], ['name' => 'nombre de la organización']);

        $request->user()->update($datos);

        return back()->with('ok', 'El perfil de la organización se guardó.');
    }
}
