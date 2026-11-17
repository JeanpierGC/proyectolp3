@extends('layouts.app')
@section('titulo', $convocatoria->titulo)

@section('contenido')
    <p><a href="{{ route('voluntario.convocatorias') }}">&larr; Volver a las convocatorias</a></p>
    <h1>{{ $convocatoria->titulo }}</h1>
    @include('partials.alertas')

    <div class="tarjeta">
        <p>{{ $convocatoria->descripcion }}</p>
        <p><strong>Organiza:</strong> {{ $convocatoria->organizacion->name }}<br>
           <strong>Categoría:</strong> {{ $convocatoria->categoria }}<br>
           <strong>Fecha:</strong> {{ $convocatoria->fecha->format('d/m/Y') }}<br>
           <strong>Lugar:</strong> {{ $convocatoria->lugar }}<br>
           <strong>Cupos libres:</strong> {{ $convocatoria->cuposDisponibles() }} de {{ $convocatoria->cupos }}</p>
    </div>

    @if($yaPostulo)
        <p class="alerta alerta-ok">Ya postulaste a esta convocatoria. Puedes ver el estado en <a href="{{ route('voluntario.postulaciones') }}">Mis postulaciones</a>.</p>
    @elseif(! $convocatoria->estaAbierta())
        <p class="alerta alerta-error">Esta convocatoria ya no está abierta.</p>
    @else
        <h2>Postular</h2>
        <div class="tarjeta formulario">
            <form method="POST" action="{{ route('voluntario.postulaciones.guardar', $convocatoria) }}" novalidate>
                @csrf
                <div class="campo">
                    <label for="motivo">¿Por qué quieres participar?</label>
                    <textarea id="motivo" name="motivo" rows="4" class="{{ $errors->has('motivo') ? 'con-error' : '' }}">{{ old('motivo') }}</textarea>
                    @error('motivo') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="disponibilidad">Tu disponibilidad</label>
                    <select id="disponibilidad" name="disponibilidad" class="{{ $errors->has('disponibilidad') ? 'con-error' : '' }}">
                        <option value="">Selecciona una opción</option>
                        @foreach($disponibilidades as $d)
                            <option value="{{ $d }}" @selected(old('disponibilidad') === $d)>{{ $d }}</option>
                        @endforeach
                    </select>
                    @error('disponibilidad') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="boton">Enviar postulación</button>
            </form>
        </div>
    @endif
@endsection
