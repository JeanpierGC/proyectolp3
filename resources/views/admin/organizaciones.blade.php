@extends('layouts.app')
@section('titulo', 'Organizaciones')

@section('contenido')
    <h1>Organizaciones registradas</h1>
    <p>Revisa los datos de cada organización antes de aprobarla.</p>
    <div class="tabla-responsive">
        <table>
            <thead><tr><th>N.°</th><th>Razón social</th><th>RUC</th><th>Fecha de registro</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($organizaciones as $org)
                    <tr>
                        <td>{{ $org['id'] }}</td>
                        <td>{{ $org['razon_social'] }}</td>
                        <td>{{ $org['ruc'] }}</td>
                        <td>{{ $org['fecha'] }}</td>
                        <td><span class="estado estado-{{ strtolower($org['estado']) }}">{{ $org['estado'] }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
