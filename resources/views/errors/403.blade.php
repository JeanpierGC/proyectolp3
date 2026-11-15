@extends('layouts.app')
@section('titulo', 'Acceso denegado')

@section('contenido')
    <div class="tarjeta centro">
        <h1>Error 403: acceso denegado</h1>
        <p>No tienes permiso para entrar a esta sección.</p>
        @auth
            <a href="{{ route('dashboard') }}" class="boton">Volver a mi panel</a>
        @else
            <a href="{{ route('inicio') }}" class="boton">Volver al inicio</a>
        @endauth
    </div>
@endsection
