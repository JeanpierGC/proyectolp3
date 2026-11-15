@extends('layouts.app')
@section('titulo', 'Asistencia')

@section('contenido')
    <h1>Registrar asistencia</h1>
    @include('partials.alertas')
    <form method="POST" action="{{ route('coordinador.asistencia.guardar') }}" novalidate>
        @csrf
        <div class="tarjeta formulario">
            <div class="dos-columnas">
                <div class="campo">
                    <label for="fecha">Fecha de la actividad</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" class="{{ $errors->has('fecha') ? 'con-error' : '' }}">
                    @error('fecha') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="horas">Horas de la actividad</label>
                    <input type="number" id="horas" name="horas" value="{{ old('horas') }}" class="{{ $errors->has('horas') ? 'con-error' : '' }}">
                    @error('horas') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Voluntario</th><th>DNI</th><th>Asistió</th></tr></thead>
                <tbody>
                    @foreach($voluntarios as $v)
                        <tr>
                            <td>{{ $v['nombre'] }}</td>
                            <td>{{ $v['dni'] }}</td>
                            <td><input type="checkbox" name="asistio[]" value="{{ $v['id'] }}" aria-label="Asistió {{ $v['nombre'] }}"></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p><button type="submit" class="boton">Guardar asistencia</button></p>
    </form>
@endsection
