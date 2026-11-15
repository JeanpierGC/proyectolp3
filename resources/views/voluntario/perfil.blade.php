@extends('layouts.app')
@section('titulo', 'Mi perfil')

@section('contenido')
    <h1>Mi perfil de voluntario</h1>
    @include('partials.alertas')
    <div class="tarjeta formulario">
        <form method="POST" action="{{ route('voluntario.perfil.guardar') }}" novalidate>
            @csrf
            <div class="dos-columnas">
                <div class="campo">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" maxlength="8" value="{{ old('dni', $usuario->dni) }}" class="{{ $errors->has('dni') ? 'con-error' : '' }}">
                    @error('dni') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" maxlength="9" value="{{ old('telefono', $usuario->telefono) }}" class="{{ $errors->has('telefono') ? 'con-error' : '' }}">
                    @error('telefono') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="campo">
                <label for="distrito">Distrito</label>
                <input type="text" id="distrito" name="distrito" value="{{ old('distrito', $usuario->distrito) }}" class="{{ $errors->has('distrito') ? 'con-error' : '' }}">
                @error('distrito') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo opciones">
                <label>Habilidades</label>
                @foreach($habilidades as $hab)
                    <label><input type="checkbox" name="habilidades[]" value="{{ $hab }}" @checked(in_array($hab, old('habilidades', $usuario->habilidades ?? [])))> {{ $hab }}</label>
                @endforeach
                @error('habilidades') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="disponibilidad">Disponibilidad</label>
                <select id="disponibilidad" name="disponibilidad" class="{{ $errors->has('disponibilidad') ? 'con-error' : '' }}">
                    <option value="">Selecciona una opción</option>
                    @foreach($disponibilidades as $d)
                        <option value="{{ $d }}" @selected(old('disponibilidad', $usuario->disponibilidad) === $d)>{{ $d }}</option>
                    @endforeach
                </select>
                @error('disponibilidad') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="boton">Guardar perfil</button>
        </form>
    </div>
@endsection
