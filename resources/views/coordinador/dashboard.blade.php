@extends('layouts.app')
@section('titulo', 'Panel del coordinador')

@section('contenido')
    <h1>Panel del coordinador</h1>
    <p>Evalúa postulaciones y registra la asistencia de tu convocatoria.</p>
    @include('partials.resumen')
    <p class="nota">Los números son datos de ejemplo para este hito.</p>
@endsection
