@extends('layouts.app')
@section('titulo', 'Publicar convocatoria')

@section('contenido')
    <h1>Publicar convocatoria</h1>
    @include('partials.alertas')
    <div class="tarjeta formulario">
        <form method="POST" action="{{ route('organizacion.convocatorias.guardar') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="titulo">Título de la actividad</label>
                <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" class="{{ $errors->has('titulo') ? 'con-error' : '' }}">
                @error('titulo') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="{{ $errors->has('descripcion') ? 'con-error' : '' }}">{{ old('descripcion') }}</textarea>
                @error('descripcion') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="dos-columnas">
                <div class="campo">
                    <label for="fecha">Fecha</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha') }}" class="{{ $errors->has('fecha') ? 'con-error' : '' }}">
                    @error('fecha') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="hora">Hora de inicio</label>
                    <input type="time" id="hora" name="hora" value="{{ old('hora') }}" class="{{ $errors->has('hora') ? 'con-error' : '' }}">
                    @error('hora') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="campo">
                <label for="lugar">Lugar</label>
                <input type="text" id="lugar" name="lugar" value="{{ old('lugar') }}" class="{{ $errors->has('lugar') ? 'con-error' : '' }}">
                @error('lugar') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="cupos">Cupos de voluntarios</label>
                <input type="number" id="cupos" name="cupos" value="{{ old('cupos') }}" class="{{ $errors->has('cupos') ? 'con-error' : '' }}">
                @error('cupos') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="perfil">Perfil requerido (opcional)</label>
                <input type="text" id="perfil" name="perfil" value="{{ old('perfil') }}" class="{{ $errors->has('perfil') ? 'con-error' : '' }}">
                @error('perfil') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="boton">Publicar</button>
        </form>
    </div>
@endsection
