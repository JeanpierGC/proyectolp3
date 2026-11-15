@extends('layouts.app')
@section('titulo', 'Postulaciones')

@section('contenido')
    <h1>Postulaciones de mi convocatoria</h1>
    <p>Convocatoria: <strong>Limpieza del río Huallaga</strong> (datos de ejemplo)</p>
    <div class="tabla-responsive">
        <table>
            <thead><tr><th>N.°</th><th>Voluntario</th><th>DNI</th><th>Habilidades</th><th>Fecha</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($postulaciones as $p)
                    <tr>
                        <td>{{ $p['id'] }}</td>
                        <td>{{ $p['voluntario'] }}</td>
                        <td>{{ $p['dni'] }}</td>
                        <td>{{ $p['habilidades'] }}</td>
                        <td>{{ $p['fecha'] }}</td>
                        <td><span class="estado estado-{{ strtolower($p['estado']) }}">{{ $p['estado'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
