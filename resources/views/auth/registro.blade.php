@extends('layouts.app')
@section('titulo', 'Registro')

@section('contenido')
    <div class="tarjeta formulario">
        <h1>Crear cuenta</h1>
        @include('partials.alertas')
        <form method="POST" action="{{ route('registro') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="name">Nombre completo (o nombre de la organización)</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'con-error' : '' }}" required autofocus>
                @error('name') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'con-error' : '' }}" required>
                @error('email') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="rol">Me registro como</label>
                <select id="rol" name="rol" class="{{ $errors->has('rol') ? 'con-error' : '' }}" required>
                    <option value="">Selecciona una opción</option>
                    <option value="voluntario" @selected(old('rol') === 'voluntario')>Voluntario</option>
                    <option value="organizacion" @selected(old('rol') === 'organizacion')>Organización</option>
                </select>
                @error('rol') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="ruc">RUC (solo si eres organización)</label>
                <input type="text" id="ruc" name="ruc" maxlength="11" value="{{ old('ruc') }}" class="{{ $errors->has('ruc') ? 'con-error' : '' }}">
                @error('ruc') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="dos-columnas">
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="{{ $errors->has('password') ? 'con-error' : '' }}" required>
                    @error('password') <div class="error-campo">{{ $message }}</div> @enderror
                </div>
                <div class="campo">
                    <label for="password_confirmation">Repite la contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>
            <button type="submit" class="boton">Registrarme</button>
            <p class="nota">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
        </form>
    </div>
@endsection
