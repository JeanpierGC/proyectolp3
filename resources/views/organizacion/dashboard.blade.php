@extends('layouts.app')
@section('titulo', 'Panel de la organización')

@section('contenido')
    <h1>Panel de la organización</h1>
    @include('partials.alertas')

    @if(! $validada)
        <p class="alerta alerta-error">Tu organización está en estado <strong>{{ $estado }}</strong>. Cuando el administrador la valide podrás publicar convocatorias.</p>
    @endif

    @include('partials.resumen')
    <a href="{{ route('organizacion.convocatorias.crear') }}" class="boton">Publicar convocatoria</a>
@endsection
