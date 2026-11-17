@extends('layouts.app')
@section('titulo', 'Mis postulaciones')

@section('contenido')
    <h1>Mis postulaciones</h1>
    @include('partials.alertas')

    @if($postulaciones->isEmpty())
        <p class="tarjeta">Todavía no has postulado a ninguna convocatoria. <a href="{{ route('voluntario.convocatorias') }}">Ver convocatorias</a></p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Organización</th><th>Fecha</th><th>Disponibilidad</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                    @foreach($postulaciones as $p)
                        <tr>
                            <td>{{ $p->convocatoria->titulo }}</td>
                            <td>{{ $p->convocatoria->organizacion->name }}</td>
                            <td>{{ $p->convocatoria->fecha->format('d/m/Y') }}</td>
                            <td>{{ $p->disponibilidad }}</td>
                            <td><span class="estado estado-{{ $p->estado }}">{{ ucfirst($p->estado) }}</span></td>
                            <td>
                                @if($p->estado === 'pendiente')
                                    <form method="POST" action="{{ route('voluntario.postulaciones.retirar', $p) }}" novalidate>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="boton boton-chico boton-acento">Retirar</button>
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
