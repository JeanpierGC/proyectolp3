@extends('layouts.app')
@section('titulo', 'Bienvenida')

@section('contenido')
    <section class="hero">
        @guest
            <h1>Bienvenido a VoluntaRed</h1>
            <p>Portal para que las organizaciones sin fines de lucro de Huánuco publiquen convocatorias, coordinen a sus voluntarios y entreguen sus constancias de participación.</p>
            <a href="{{ route('registro') }}" class="boton boton-acento">Crear mi cuenta</a>
            <a href="{{ route('login') }}" class="boton">Ya tengo cuenta</a>
        @endguest
        @auth
            <h1>Hola, {{ auth()->user()->name }}</h1>
            <p>Ya iniciaste sesión como <strong>{{ auth()->user()->rol }}</strong>. Entra a tu panel para continuar.</p>
            <a href="{{ route('dashboard') }}" class="boton boton-acento">Ir a mi panel</a>
        @endauth
    </section>

    <h2>¿Cómo funciona?</h2>
    <div class="rejilla">
        @foreach($pasos as $i => $paso)
            <div class="dato">
                <div class="valor">{{ $i + 1 }}</div>
                <strong>{{ $paso['titulo'] }}</strong>
                <div class="titulo">{{ $paso['texto'] }}</div>
            </div>
        @endforeach
    </div>
@endsection
