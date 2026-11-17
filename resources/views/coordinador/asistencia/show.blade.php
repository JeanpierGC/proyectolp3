@extends('layouts.app')
@section('titulo', 'Asistencia: '.$convocatoria->titulo)

@section('contenido')
    <p><a href="{{ route('coordinador.asistencia') }}">&larr; Volver</a></p>
    <h1>{{ $convocatoria->titulo }}</h1>
    <p>{{ $convocatoria->fecha->format('d/m/Y') }} · {{ $convocatoria->lugar }}</p>
    @include('partials.alertas')

    @if(! $puedeRegistrar)
        <p class="alerta alerta-error">La asistencia se podrá registrar desde el día de la actividad ({{ $convocatoria->fecha->format('d/m/Y') }}).</p>
    @endif

    <form method="POST" action="{{ route('coordinador.asistencia.guardar', $convocatoria) }}" novalidate>
        @csrf
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Voluntario</th><th>DNI</th><th>¿Asistió?</th><th>Horas</th></tr></thead>
                <tbody>
                    @foreach($aprobados as $p)
                        <tr>
                            <td>{{ $p->voluntario->name }}</td>
                            <td>{{ $p->voluntario->dni ?? 'Sin dato' }}</td>
                            <td><input type="checkbox" name="asistio[{{ $p->id }}]" value="1" @checked(old("asistio.{$p->id}"))></td>
                            <td style="width:110px">
                                <input type="number" name="horas[{{ $p->id }}]" value="{{ old("horas.{$p->id}") }}" class="{{ $errors->has("horas.{$p->id}") ? 'con-error' : '' }}">
                                @error("horas.{$p->id}") <div class="error-campo">{{ $message }}</div> @enderror
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p><button type="submit" class="boton">Guardar asistencia y finalizar actividad</button></p>
    </form>
@endsection
