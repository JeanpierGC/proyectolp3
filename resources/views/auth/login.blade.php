@extends('layouts.app')
@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Iniciar sesión</h1>
        @include('partials.alertas')
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'con-error' : '' }}" required autofocus>
                @error('email') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" class="{{ $errors->has('password') ? 'con-error' : '' }}" required>
                @error('password') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo opciones">
                <label><input type="checkbox" name="recordar" value="1"> Recordarme</label>
            </div>
            <button type="submit" class="boton">Ingresar</button>
            <p class="nota"><a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a></p>
            <p class="nota">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate aquí</a></p>
        </form>
    </div>
@endsection
