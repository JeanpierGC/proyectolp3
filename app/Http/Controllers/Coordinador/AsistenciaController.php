<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use App\Models\Notificacion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AsistenciaController extends Controller
{
    /**
     * Actividades con voluntarios aprobados que todavía no finalizan.
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $convocatorias = $request->user()->convocatoriasAsignadas()->where('estado', '!=', 'finalizada')
            ->whereHas('postulaciones', fn ($q) => $q->where('estado', 'aprobada'))
            ->withCount(['postulaciones as aprobadas_count' => fn ($q) => $q->where('estado', 'aprobada')])
            ->orderBy('fecha')
            ->get();

        return view('coordinador.asistencia.index', compact('convocatorias'));
    }

    /**
     * Lista de aprobados para marcar asistencia y horas.
     *
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\View\View
     */
    public function show(Request $request, Convocatoria $convocatoria)
    {
        $this->autorizar($request, $convocatoria);

        return view('coordinador.asistencia.show', [
            'convocatoria' => $convocatoria,
            'aprobados' => $convocatoria->aprobados()->get(),
            'puedeRegistrar' => $convocatoria->estado !== 'finalizada' && ($convocatoria->fecha->isToday() || $convocatoria->fecha->isPast()),
        ]);
    }

    /**
     * Guarda la asistencia y las horas de cada voluntario aprobado
     * y marca la actividad como finalizada (desde ahí se generan las constancias).
     */
    public function store(Request $request, Convocatoria $convocatoria)
    {
        $this->autorizar($request, $convocatoria);

        if ($convocatoria->estado === 'finalizada') {
            return back()->withErrors(['asistencia' => 'Esta actividad ya fue finalizada.']);
        }
        if ($convocatoria->fecha->isFuture() && ! $convocatoria->fecha->isToday()) {
            return back()->withErrors(['asistencia' => 'Todavía no se puede registrar asistencia: la actividad es el '.$convocatoria->fecha->format('d/m/Y').'.']);
        }

        $aprobados = $convocatoria->aprobados()->get();
        $asistieron = (array) $request->input('asistio', []);

        // Las horas son obligatorias solo para quienes asistieron
        $reglas = [];
        foreach ($aprobados as $p) {
            if (isset($asistieron[$p->id])) {
                $reglas["horas.{$p->id}"] = ['required', 'integer', 'min:1', 'max:12'];
            }
        }
        $request->validate($reglas, [
            'horas.*.required' => 'Indica las horas de cada voluntario que asistió.',
            'horas.*.integer' => 'Las horas deben ser un número entero.',
            'horas.*.min' => 'Las horas deben ser entre 1 y 12.',
            'horas.*.max' => 'Las horas deben ser entre 1 y 12.',
        ]);

        foreach ($aprobados as $p) {
            $vino = isset($asistieron[$p->id]);
            $p->update([
                'asistio' => $vino,
                'horas' => $vino ? (int) $request->input("horas.{$p->id}") : null,
                'codigo_constancia' => $vino ? strtoupper(Str::random(10)) : null,
            ]);
            if ($vino) {
                Notificacion::avisar($p->voluntario, 'Ya puedes descargar tu constancia de "'.$convocatoria->titulo.'".');
            }
        }
        $convocatoria->update(['estado' => 'finalizada']);

        return redirect()->route('coordinador.asistencia')->with('ok', 'Se registró la asistencia y la actividad "'.$convocatoria->titulo.'" quedó finalizada.');
    }

    /** Un coordinador solo atiende las convocatorias que su organización le asignó. */
    private function autorizar(Request $request, Convocatoria $convocatoria): void
    {
        abort_unless($convocatoria->coordinador_id === $request->user()->id, 403);
    }
}
