<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OrganizacionController extends Controller
{
    // LISTADO: organizaciones registradas, las pendientes primero
    public function index()
    {
        $organizaciones = User::where('rol', 'organizacion')
            ->orderByRaw("case estado_validacion when 'pendiente' then 0 else 1 end")
            ->orderBy('name')
            ->get();

        return view('admin.organizaciones', compact('organizaciones'));
    }

    // VALIDAR: aprueba o rechaza el registro de una organización
    public function validar(Request $request, User $organizacion)
    {
        abort_unless($organizacion->rol === 'organizacion', 404);

        $datos = $request->validate(['decision' => ['required', 'in:validada,rechazada']]);
        $organizacion->update(['estado_validacion' => $datos['decision']]);

        return back()->with('ok', 'La organización "'.$organizacion->name.'" quedó '.($datos['decision'] === 'validada' ? 'validada' : 'rechazada').'.');
    }
}
