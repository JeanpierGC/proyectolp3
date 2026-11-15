@extends('layouts.app')
@section('titulo', 'Panel del administrador')

@section('contenido')
    <h1>Panel del administrador</h1>
    <p>Valida organizaciones y administra los catálogos del sistema.</p>
    @include('partials.resumen')
    <p class="nota">Los números son datos de ejemplo para este hito.</p>
@endsection
