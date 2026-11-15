@extends('layouts.app')
@section('titulo', 'Panel del voluntario')

@section('contenido')
    <h1>Panel del voluntario</h1>
    <p>Busca convocatorias, postula y revisa tu avance.</p>
    @include('partials.resumen')
    <p class="nota">Los números son datos de ejemplo para este hito.</p>
@endsection
