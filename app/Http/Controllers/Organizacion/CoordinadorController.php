<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Notificacion;
use App\Models\User;
use Illuminate\Http\Request;

class CoordinadorController extends Controller
{
    /**
     * Lista los coordinadores de la organización y sus convocatorias para asignarlos.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $organizacion = $request->user();

        return view('organizacion.coordinadores', [
            'coordinadores' => $organizacion->coordinadores()->withCount('convocatoriasAsignadas')->get(),
            'convocatorias' => $organizacion->convocatorias()->with('coordinador')->orderBy('fecha')->get(),
        ]);
    }

    /**
     * Valida y registra un coordinador nuevo dentro de la organización.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['name' => 'nombre', 'email' => 'correo', 'password' => 'contraseña']);

        User::create($datos + ['rol' => 'coordinador', 'organizacion_id' => $request->user()->id]);

        return back()->with('ok', 'El coordinador "'.$datos['name'].'" fue registrado.');
    }

    /**
     * Asigna un coordinador de la organización a una de sus convocatorias.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function asignar(Request $request, Convocatoria $convocatoria)
    {
        abort_unless($convocatoria->organizacion_id === $request->user()->id, 403);

        $datos = $request->validate([
            'coordinador_id' => ['required', 'exists:users,id'],
        ], ['coordinador_id.required' => 'Elige un coordinador.'], ['coordinador_id' => 'coordinador']);

        $coordinador = $request->user()->coordinadores()->find($datos['coordinador_id']);
        if (! $coordinador) {
            return back()->withErrors(['coordinador_id' => 'Ese coordinador no pertenece a tu organización.']);
        }

        $convocatoria->update(['coordinador_id' => $coordinador->id]);
        Notificacion::avisar($coordinador, 'Te asignaron la convocatoria "'.$convocatoria->titulo.'".');

        return back()->with('ok', 'Asignaste a '.$coordinador->name.' a "'.$convocatoria->titulo.'".');
    }
}
