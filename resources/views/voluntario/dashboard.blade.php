@extends('layouts.app')
@section('titulo', 'Panel del voluntario')

@section('contenido')
    <h1>Hola, {{ auth()->user()->name }}</h1>
    <p>Busca convocatorias, postula y revisa tu avance.</p>
    @include('partials.alertas')
    @include('partials.resumen')

    <h2>Tus actividades aprobadas</h2>
    @forelse($proximas as $p)
        <div class="tarjeta">
            <strong>{{ $p->convocatoria->titulo }}</strong> &mdash; {{ $p->convocatoria->fecha->format('d/m/Y') }}, {{ $p->convocatoria->lugar }}
        </div>
    @empty
        <p class="tarjeta">Aún no tienes actividades aprobadas. <a href="{{ route('voluntario.convocatorias') }}">Busca una convocatoria</a>.</p>
    @endforelse
@endsection
