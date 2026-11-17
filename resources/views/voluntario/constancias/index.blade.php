@extends('layouts.app')
@section('titulo', 'Mis constancias')

@section('contenido')
    <h1>Mis constancias</h1>
    @include('partials.alertas')
    <p>Horas de voluntariado acumuladas: <strong>{{ $totalHoras }}</strong></p>

    @if($constancias->isEmpty())
        <p class="tarjeta">Aún no tienes constancias. Se generan cuando el coordinador registra tu asistencia.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Organización</th><th>Fecha</th><th>Horas</th><th></th></tr></thead>
                <tbody>
                    @foreach($constancias as $c)
                        <tr>
                            <td>{{ $c->convocatoria->titulo }}</td>
                            <td>{{ $c->convocatoria->organizacion->name }}</td>
                            <td>{{ $c->convocatoria->fecha->format('d/m/Y') }}</td>
                            <td>{{ $c->horas }}</td>
                            <td><a href="{{ route('voluntario.constancias.ver', $c) }}" class="boton boton-chico">Ver constancia</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
