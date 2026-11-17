@extends('layouts.app')
@section('titulo', $convocatoria->exists ? 'Editar convocatoria' : 'Publicar convocatoria')

@section('contenido')
    <h1>{{ $convocatoria->exists ? 'Editar convocatoria' : 'Publicar convocatoria' }}</h1>
    @include('partials.alertas')

    @if(! $validada)
        <p class="alerta alerta-error">Tu organización aún no fue validada por el administrador, por eso no puedes publicar.</p>
    @endif

    <div class="tarjeta formulario">
        <form method="POST" action="{{ $convocatoria->exists ? route('organizacion.convocatorias.actualizar', $convocatoria) : route('organizacion.convocatorias.guardar') }}" novalidate>
            @csrf
            @if($convocatoria->exists) @method('PUT') @endif
            <div class="campo">
                <label for="titulo">Título de la actividad</label>
                <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $convocatoria->titulo) }}" class="{{ $errors->has('titulo') ? 'con-error' : '' }}">
                @error('titulo') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="{{ $errors->has('descripcion') ? 'con-error' : '' }}">{{ old('descripcion', $convocatoria->descripcion) }}</textarea>
                @error('descripcion') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="dos-columnas">
                <div class="campo">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" class="{{ $errors->has('categoria') ? 'con-error' : '' }}">
                        <option value="">Selecciona una opción</option>
                        @foreach($categorias as $c)
                            <option value="{{ $c }}" @selected(old('categoria', $convocatoria->categoria) === $c)>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('categoria') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="fecha">Fecha</label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha', optional($convocatoria->fecha)->format('Y-m-d')) }}" class="{{ $errors->has('fecha') ? 'con-error' : '' }}">
                    @error('fecha') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="dos-columnas">
                <div class="campo">
                    <label for="lugar">Lugar</label>
                    <input type="text" id="lugar" name="lugar" value="{{ old('lugar', $convocatoria->lugar) }}" class="{{ $errors->has('lugar') ? 'con-error' : '' }}">
                    @error('lugar') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="cupos">Cupos</label>
                    <input type="number" id="cupos" name="cupos" value="{{ old('cupos', $convocatoria->cupos) }}" class="{{ $errors->has('cupos') ? 'con-error' : '' }}">
                    @error('cupos') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
            </div>
            <button type="submit" class="boton">{{ $convocatoria->exists ? 'Guardar cambios' : 'Publicar' }}</button>
            <a href="{{ route('organizacion.convocatorias') }}" class="boton boton-acento">Cancelar</a>
        </form>
    </div>
@endsection
