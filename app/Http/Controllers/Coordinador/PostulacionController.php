<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use DomainException;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    /**
     * Postulaciones de todas las convocatorias, con filtro por estado.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $postulaciones = Postulacion::with(['voluntario', 'convocatoria'])
            ->whereIn('convocatoria_id', $request->user()->convocatoriasAsignadas()->select('id'))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderByRaw("case estado when 'pendiente' then 0 else 1 end")
            ->latest()
            ->get();

        return view('coordinador.postulaciones', compact('postulaciones', 'estado'));
    }

    /**
     * Aprueba o rechaza una postulación pendiente.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Postulacion  $postulacion  Postulación seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function evaluar(Request $request, Postulacion $postulacion)
    {
        abort_unless($postulacion->convocatoria->coordinador_id === $request->user()->id, 403);

        $datos = $request->validate(['decision' => ['required', 'in:aprobada,rechazada']]);

        try {
            $postulacion->evaluar($datos['decision']);
        } catch (DomainException $e) {
            return back()->withErrors(['postulacion' => $e->getMessage()]);
        }

        return back()->with('ok', 'La postulación de '.$postulacion->voluntario->name.' fue '.($datos['decision'] === 'aprobada' ? 'aprobada' : 'rechazada').'.');
    }
}
