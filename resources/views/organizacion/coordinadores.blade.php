@extends('layouts.app')
@section('titulo', 'Coordinadores')

@section('contenido')
    <h1>Coordinadores</h1>
    @include('partials.alertas')

    <div class="tarjeta formulario">
        <h2>Registrar coordinador</h2>
        <form method="POST" action="{{ route('organizacion.coordinadores.guardar') }}" novalidate>
            @csrf
            <div class="campo">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="{{ $errors->has('name') ? 'con-error' : '' }}">
                @error('name') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="{{ $errors->has('email') ? 'con-error' : '' }}">
                @error('email') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="password">Contraseña (mínimo 8 caracteres)</label>
                <input type="password" id="password" name="password" class="{{ $errors->has('password') ? 'con-error' : '' }}">
                @error('password') <div class="error-campo">{{ $message }}</div> @enderror
            </div>
            <div class="campo">
                <label for="password_confirmation">Repite la contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation">
            </div>
            <button type="submit" class="boton">Registrar coordinador</button>
        </form>
    </div>

    <h2>Mis coordinadores</h2>
    @if($coordinadores->isEmpty())
        <p class="tarjeta">Todavía no registraste coordinadores.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Nombre</th><th>Correo</th><th>Convocatorias asignadas</th></tr></thead>
                <tbody>
                    @foreach($coordinadores as $c)
                        <tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->convocatorias_asignadas_count }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <h2>Asignar coordinador a una convocatoria</h2>
    @if($convocatorias->isEmpty())
        <p class="tarjeta">Publica una convocatoria para poder asignarle un coordinador.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Fecha</th><th>Coordinador actual</th><th>Asignar</th></tr></thead>
                <tbody>
                    @foreach($convocatorias as $c)
                        <tr>
                            <td>{{ $c->titulo }}</td>
                            <td>{{ $c->fecha->format('d/m/Y') }}</td>
                            <td>{{ $c->coordinador->name ?? 'Sin asignar' }}</td>
                            <td>
                                <form method="POST" action="{{ route('organizacion.coordinadores.asignar', $c) }}" novalidate>
                                    @csrf @method('PATCH')
                                    <select name="coordinador_id">
                                        <option value="">Elige un coordinador</option>
                                        @foreach($coordinadores as $co)
                                            <option value="{{ $co->id }}" @selected($c->coordinador_id === $co->id)>{{ $co->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="boton boton-chico">Asignar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
