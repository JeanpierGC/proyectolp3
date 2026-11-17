@extends('layouts.app')
@section('titulo', 'Asistencia')

@section('contenido')
    <h1>Registro de asistencia</h1>
    @include('partials.alertas')

    @if($convocatorias->isEmpty())
        <p class="tarjeta">No hay actividades con voluntarios aprobados pendientes de asistencia.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Fecha</th><th>Lugar</th><th>Aprobados</th><th></th></tr></thead>
                <tbody>
                    @foreach($convocatorias as $c)
                        <tr>
                            <td>{{ $c->titulo }}</td>
                            <td>{{ $c->fecha->format('d/m/Y') }}</td>
                            <td>{{ $c->lugar }}</td>
                            <td>{{ $c->aprobadas_count }}</td>
                            <td><a href="{{ route('coordinador.asistencia.ver', $c) }}" class="boton boton-chico">Registrar</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
