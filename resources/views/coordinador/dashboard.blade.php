@extends('layouts.app')
@section('titulo', 'Panel del coordinador')

@section('contenido')
    <h1>Panel del coordinador</h1>
    <p>Evalúa las postulaciones y registra la asistencia de los voluntarios.</p>
    @include('partials.alertas')
    @include('partials.resumen')
    <a href="{{ route('coordinador.postulaciones', ['estado' => 'pendiente']) }}" class="boton">Evaluar pendientes</a>
@endsection
