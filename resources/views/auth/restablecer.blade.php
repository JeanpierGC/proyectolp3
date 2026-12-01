@extends('layouts.app')
@section('titulo', 'Nueva contraseña')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Crear una contraseña nueva</h1>
        @include('partials.alertas')
        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="{{ $errors->has('email') ? 'con-error' : '' }}">
                @error('email') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="password">Contraseña nueva (mínimo 8 caracteres)</label>
                <input type="password" id="password" name="password" class="{{ $errors->has('password') ? 'con-error' : '' }}">
                @error('password') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="password_confirmation">Repite la contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
            <button type="submit" class="boton">Guardar contraseña</button>
        </form>
    </div>
@endsection
