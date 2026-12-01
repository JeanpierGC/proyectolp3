@extends('layouts.app')
@section('titulo', 'Perfil de la organización')

@section('contenido')
    <h1>Perfil de la organización</h1>
    @include('partials.alertas')

    <div class="tarjeta formulario">
        <form method="POST" action="{{ route('organizacion.perfil.guardar') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="name">Nombre de la organización</label>
                <input type="text" id="name" name="name" value="{{ old('name', $organizacion->name) }}" class="{{ $errors->has('name') ? 'con-error' : '' }}">
                @error('name') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label>RUC (no se puede cambiar)</label>
                <input type="text" value="{{ $organizacion->ruc }}" disabled>
            </div>
            <div class="campo">
                <label for="telefono">Teléfono (9 dígitos)</label>
                <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $organizacion->telefono) }}" class="{{ $errors->has('telefono') ? 'con-error' : '' }}">
                @error('telefono') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="distrito">Distrito</label>
                <input type="text" id="distrito" name="distrito" value="{{ old('distrito', $organizacion->distrito) }}" class="{{ $errors->has('distrito') ? 'con-error' : '' }}">
                @error('distrito') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="descripcion">Descripción (máximo 500 caracteres)</label>
                <textarea id="descripcion" name="descripcion" rows="4" class="{{ $errors->has('descripcion') ? 'con-error' : '' }}">{{ old('descripcion', $organizacion->descripcion) }}</textarea>
                @error('descripcion') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="boton">Guardar perfil</button>
        </form>
    </div>
@endsection
