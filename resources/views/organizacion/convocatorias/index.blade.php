@extends('layouts.app')
@section('titulo', 'Mis convocatorias')

@section('contenido')
    <h1>Mis convocatorias</h1>
    @include('partials.alertas')
    <p><a href="{{ route('organizacion.convocatorias.crear') }}" class="boton">Publicar convocatoria</a></p>

    @if($convocatorias->isEmpty())
        <p class="tarjeta">Todavía no publicaste convocatorias.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Fecha</th><th>Lugar</th><th>Cupos</th><th>Postulantes</th><th>Aprobados</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                    @foreach($convocatorias as $c)
                        <tr>
                            <td>{{ $c->titulo }}</td>
                            <td>{{ $c->fecha->format('d/m/Y') }}</td>
                            <td>{{ $c->lugar }}</td>
                            <td>{{ $c->cupos }}</td>
                            <td>{{ $c->postulaciones_count }}</td>
                            <td>{{ $c->aprobadas_count }}</td>
                            <td><span class="estado estado-{{ $c->estado === 'abierta' ? 'publicada' : $c->estado }}">{{ ucfirst($c->estado) }}</span></td>
                            <td>
                                @if($c->estado !== 'finalizada')
                                    <a href="{{ route('organizacion.convocatorias.editar', $c) }}" class="boton boton-chico">Editar</a>
                                @endif
                                @if($c->estado === 'abierta')
                                    <form method="POST" action="{{ route('organizacion.convocatorias.cerrar', $c) }}" style="display:inline" novalidate>
                                        @csrf @method('PATCH')
                                        <button type="submit" class="boton boton-chico boton-acento">Cerrar</button>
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
