<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConvocatoriaController extends Controller
{
    /**
     * Convocatorias de la organización que inició sesión.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $convocatorias = $request->user()->convocatorias()
            ->withCount(['postulaciones', 'postulaciones as aprobadas_count' => fn ($q) => $q->where('estado', 'aprobada')])
            ->orderByDesc('fecha')
            ->get();

        return view('organizacion.convocatorias.index', compact('convocatorias'));
    }

    /**
     * Muestra el formulario para publicar una convocatoria.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        return view('organizacion.convocatorias.form', [
            'convocatoria' => new Convocatoria(),
            'categorias' => Convocatoria::CATEGORIAS,
            'validada' => $request->user()->estaValidada(),
        ]);
    }

    /**
     * Solo las organizaciones validadas pueden crear convocatorias.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        if (! $request->user()->estaValidada()) {
            return back()->withInput()->withErrors(['convocatoria' => 'Tu organización aún no fue validada por el administrador.']);
        }

        $datos = $this->validar($request, true);
        $request->user()->convocatorias()->create($datos + ['estado' => 'abierta']);

        return redirect()->route('organizacion.convocatorias')->with('ok', 'La convocatoria "'.$datos['titulo'].'" fue publicada.');
    }

    /**
     * Muestra el formulario para editar una convocatoria propia.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\View\View
     */
    public function edit(Request $request, Convocatoria $convocatoria)
    {
        $this->autorizar($request, $convocatoria);

        return view('organizacion.convocatorias.form', [
            'convocatoria' => $convocatoria,
            'categorias' => Convocatoria::CATEGORIAS,
            'validada' => true,
        ]);
    }

    /**
     * Valida y guarda los cambios de una convocatoria propia.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Convocatoria $convocatoria)
    {
        $this->autorizar($request, $convocatoria);

        if ($convocatoria->estado === 'finalizada') {
            return back()->withErrors(['convocatoria' => 'No se puede editar una actividad finalizada.']);
        }

        $convocatoria->update($this->validar($request, false));

        return redirect()->route('organizacion.convocatorias')->with('ok', 'Los cambios se guardaron.');
    }

    /**
     * Deja de recibir postulaciones.
     *
     * @param  Request  $request  Datos de la petición
     * @param  Convocatoria  $convocatoria  Convocatoria seleccionada
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cerrar(Request $request, Convocatoria $convocatoria)
    {
        $this->autorizar($request, $convocatoria);

        if ($convocatoria->estado === 'abierta') {
            $convocatoria->update(['estado' => 'cerrada']);
        }

        return back()->with('ok', 'La convocatoria fue cerrada.');
    }

    /** Valida el formulario; al publicar la fecha debe ser futura. */
    private function validar(Request $request, bool $nueva): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            'descripcion' => ['required', 'string', 'max:500'],
            'categoria' => ['required', Rule::in(Convocatoria::CATEGORIAS)],
            'lugar' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date', $nueva ? 'after:today' : 'after_or_equal:today'],
            'cupos' => ['required', 'integer', 'min:1', 'max:500'],
        ], [], [
            'titulo' => 'título', 'descripcion' => 'descripción', 'categoria' => 'categoría',
            'lugar' => 'lugar', 'fecha' => 'fecha', 'cupos' => 'cupos',
        ]);
    }

    /** Una organización solo toca sus propias convocatorias. */
    private function autorizar(Request $request, Convocatoria $convocatoria): void
    {
        abort_unless($convocatoria->organizacion_id === $request->user()->id, 403, 'Esta convocatoria no es de tu organización.');
    }
}
