@extends('layouts.app')
@section('titulo', 'Mis convocatorias')

@section('contenido')
    <h1>Mis convocatorias</h1>
    <p><a class="boton" href="{{ route('organizacion.convocatorias.crear') }}">Publicar nueva convocatoria</a></p>
    <div class="tabla-responsive">
        <table>
            <thead><tr><th>N.°</th><th>Título</th><th>Fecha</th><th>Lugar</th><th>Cupos</th><th>Postulantes</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($convocatorias as $c)
                    <tr>
                        <td>{{ $c['id'] }}</td>
                        <td>{{ $c['titulo'] }}</td>
                        <td>{{ $c['fecha'] }}</td>
                        <td>{{ $c['lugar'] }}</td>
                        <td>{{ $c['cupos'] }}</td>
                        <td>{{ $c['postulantes'] }}</td>
                        <td><span class="estado estado-{{ strtolower($c['estado']) }}">{{ $c['estado'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
