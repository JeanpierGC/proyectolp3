<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use DomainException;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    /**
     * Postulaciones del voluntario que inició sesión.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $postulaciones = $request->user()->postulaciones()
            ->with('convocatoria.organizacion')
            ->latest()
            ->get();

        return view('voluntario.postulaciones.index', compact('postulaciones'));
    }

    /**
     * Guarda la postulación (valida el formulario y las reglas del negocio).
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, Convocatoria $convocatoria)
    {
        $datos = $request->validate([
            'motivo' => ['required', 'string', 'min:20', 'max:500'],
            'disponibilidad' => ['required', 'in:'.implode(',', Postulacion::DISPONIBILIDADES)],
        ], [
            'motivo.min' => 'Cuéntanos un poco más: el motivo debe tener al menos 20 caracteres.',
        ], [
            'motivo' => 'motivo',
            'disponibilidad' => 'disponibilidad',
        ]);

        try {
            Postulacion::registrar($request->user(), $convocatoria, $datos);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['postulacion' => $e->getMessage()]);
        }

        return redirect()->route('voluntario.postulaciones')
            ->with('ok', 'Tu postulación a "'.$convocatoria->titulo.'" fue enviada correctamente.');
    }

    /**
     * El voluntario cancela una postulación pendiente.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Postulacion  $postulacion  Postulación seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->user_id === $request->user()->id, 403, 'Esta postulación no es tuya.');

        try {
            $postulacion->retirar();
        } catch (DomainException $e) {
            return back()->withErrors(['postulacion' => $e->getMessage()]);
        }

        return back()->with('ok', 'Retiraste tu postulación.');
    }
}
