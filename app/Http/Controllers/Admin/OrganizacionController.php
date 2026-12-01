<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    /**
     * Organizaciones registradas, las pendientes primero.
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $organizaciones = User::where('rol', 'organizacion')
            ->orderByRaw("case estado_validacion when 'pendiente' then 0 else 1 end")
            ->orderBy('name')
            ->get();

        return view('admin.organizaciones', compact('organizaciones'));
    }

    /**
     * Aprueba o rechaza el registro de una organización.
     *
     * @param  Request  $request  Datos de la petición
     * @param  User  $organizacion  Organización seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function validar(Request $request, User $organizacion)
    {
        abort_unless($organizacion->rol === 'organizacion', 404);

        $datos = $request->validate(['decision' => ['required', 'in:validada,rechazada']]);
        $organizacion->update(['estado_validacion' => $datos['decision']]);
        Notificacion::avisar($organizacion, 'El administrador revisó tu registro: tu organización quedó '.$datos['decision'].'.');

        return back()->with('ok', 'La organización "'.$organizacion->name.'" quedó '.($datos['decision'] === 'validada' ? 'validada' : 'rechazada').'.');
    }
}
