@extends('layouts.app')
@section('titulo', 'Recuperar contraseña')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Recuperar contraseña</h1>
        @include('partials.alertas')
        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="email">Correo electrónico de tu cuenta</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'con-error' : '' }}" autofocus>
                @error('email') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="boton">Enviar enlace</button>
            <p class="nota"><a href="{{ route('login') }}">Volver a iniciar sesión</a></p>
        </form>
    </div>
@endsection
