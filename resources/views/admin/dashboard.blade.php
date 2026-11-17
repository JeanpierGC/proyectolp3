@extends('layouts.app')
@section('titulo', 'Panel del administrador')

@section('contenido')
    <h1>Panel del administrador</h1>
    <p>Valida organizaciones y administra el catálogo de habilidades.</p>
    @include('partials.alertas')
    @include('partials.resumen')
    <a href="{{ route('admin.organizaciones') }}" class="boton">Ver organizaciones</a>
@endsection
