@extends('layouts.app')
@section('titulo', 'Habilidades')

@section('contenido')
    <h1>Catálogo de habilidades</h1>
    @include('partials.alertas')

    <div class="tarjeta formulario">
        <h2>Nueva habilidad</h2>
        <form method="POST" action="{{ route('admin.habilidades.guardar') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="nombre">Nombre de la habilidad</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="{{ $errors->has('nombre') ? 'con-error' : '' }}">
                @error('nombre') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria" class="{{ $errors->has('categoria') ? 'con-error' : '' }}">
                    <option value="">Selecciona una categoría</option>
                    @foreach(['Salud', 'Educación', 'Medio ambiente', 'Comunicación', 'Otros'] as $cat)
                        <option value="{{ $cat }}" @selected(old('categoria') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                @error('categoria') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="boton">Agregar habilidad</button>
        </form>
    </div>

    <div class="tabla-responsive">
        <table>
            <thead><tr><th>N.°</th><th>Habilidad</th><th>Categoría</th></tr></thead>
            <tbody>
                @foreach($habilidades as $h)
                    <tr><td>{{ $h['id'] }}</td><td>{{ $h['nombre'] }}</td><td>{{ $h['categoria'] }}</td></tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
