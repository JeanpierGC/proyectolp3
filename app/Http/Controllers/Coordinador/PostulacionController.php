<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use DomainException;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    // LISTADO: postulaciones de todas las convocatorias, con filtro por estado
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        $postulaciones = Postulacion::with(['voluntario', 'convocatoria'])
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            ->orderByRaw("case estado when 'pendiente' then 0 else 1 end")
            ->latest()
            ->get();

        return view('coordinador.postulaciones', compact('postulaciones', 'estado'));
    }

    // EVALUAR: aprueba o rechaza una postulación pendiente
    public function evaluar(Request $request, Postulacion $postulacion)
    {
        $datos = $request->validate(['decision' => ['required', 'in:aprobada,rechazada']]);

        try {
            $postulacion->evaluar($datos['decision']);
        } catch (DomainException $e) {
            return back()->withErrors(['postulacion' => $e->getMessage()]);
        }

        return back()->with('ok', 'La postulación de '.$postulacion->voluntario->name.' fue '.($datos['decision'] === 'aprobada' ? 'aprobada' : 'rechazada').'.');
    }
}
