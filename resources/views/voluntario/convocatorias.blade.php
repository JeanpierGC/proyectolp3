@extends('layouts.app')
@section('titulo', 'Convocatorias')

@section('contenido')
    <h1>Convocatorias disponibles</h1>
    <div class="tabla-responsive">
        <table>
            <thead><tr><th>Actividad</th><th>Organización</th><th>Fecha</th><th>Lugar</th><th>Cupos</th></tr></thead>
            <tbody>
                @foreach($convocatorias as $c)
                    <tr>
                        <td>{{ $c['titulo'] }}</td>
                        <td>{{ $c['organizacion'] }}</td>
                        <td>{{ $c['fecha'] }}</td>
                        <td>{{ $c['lugar'] }}</td>
                        <td>{{ $c['cupos'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="nota">La opción de postular se agregará en el siguiente hito.</p>
@endsection
