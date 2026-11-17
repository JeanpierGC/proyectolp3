@extends('layouts.app')
@section('titulo', 'Postulaciones')

@section('contenido')
    <h1>Postulaciones recibidas</h1>
    @include('partials.alertas')

    <form method="GET" action="{{ route('coordinador.postulaciones') }}" class="tarjeta formulario" novalidate>
        <div class="campo">
            <label for="estado">Filtrar por estado</label>
            <select id="estado" name="estado">
                <option value="">Todas</option>
                @foreach(['pendiente', 'aprobada', 'rechazada'] as $e)
                    <option value="{{ $e }}" @selected($estado === $e)>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="boton">Filtrar</button>
    </form>

    @if($postulaciones->isEmpty())
        <p class="tarjeta">No hay postulaciones con ese filtro.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Voluntario</th><th>DNI</th><th>Habilidades</th><th>Actividad</th><th>Disponibilidad</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                    @foreach($postulaciones as $p)
                        <tr>
                            <td>{{ $p->voluntario->name }}</td>
                            <td>{{ $p->voluntario->dni ?? 'Sin dato' }}</td>
                            <td>{{ implode(', ', $p->voluntario->habilidades ?? []) ?: 'Sin dato' }}</td>
                            <td>{{ $p->convocatoria->titulo }}</td>
                            <td>{{ $p->disponibilidad }}</td>
                            <td><span class="estado estado-{{ $p->estado }}">{{ ucfirst($p->estado) }}</span></td>
                            <td>
                                @if($p->estado === 'pendiente')
                                    <form method="POST" action="{{ route('coordinador.postulaciones.evaluar', $p) }}" style="display:inline" novalidate>
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="decision" value="aprobada">
                                        <button type="submit" class="boton boton-chico">Aprobar</button>
                                    </form>
                                    <form method="POST" action="{{ route('coordinador.postulaciones.evaluar', $p) }}" style="display:inline" novalidate>
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="decision" value="rechazada">
                                        <button type="submit" class="boton boton-chico boton-acento">Rechazar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
