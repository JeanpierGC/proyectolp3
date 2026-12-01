@extends('layouts.app')
@section('titulo', 'Verificar constancia')

@section('contenido')
    <h1>Verificar una constancia</h1>
    <form method="GET" action="{{ route('verificar') }}" class="tarjeta formulario" novalidate>
        <div class="campo">
            <label for="codigo">Código de la constancia</label>
            <input type="text" id="codigo" name="codigo" value="{{ $codigo }}" maxlength="12">
        </div>
        <button type="submit" class="boton">Verificar</button>
    </form>

    @if($codigo !== '')
        @if($constancia)
            <div class="alerta alerta-ok">
                Constancia auténtica. {{ $constancia->voluntario->name }} participó en "{{ $constancia->convocatoria->titulo }}"
                de {{ $constancia->convocatoria->organizacion->name }} el {{ $constancia->convocatoria->fecha->format('d/m/Y') }}
                con {{ $constancia->horas }} hora(s) de servicio.
            </div>
        @else
            <div class="alerta alerta-error">No existe una constancia con el código {{ $codigo }}.</div>
        @endif
    @endif
@endsection
