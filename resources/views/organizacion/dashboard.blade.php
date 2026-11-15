@extends('layouts.app')
@section('titulo', 'Panel de la organización')

@section('contenido')
    <h1>Panel de la organización</h1>
    <p>Publica convocatorias y revisa cómo van tus actividades.</p>
    @include('partials.resumen')
    <p class="nota">Los números son datos de ejemplo para este hito.</p>
@endsection
