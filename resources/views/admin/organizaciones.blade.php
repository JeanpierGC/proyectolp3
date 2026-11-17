@extends('layouts.app')
@section('titulo', 'Organizaciones')

@section('contenido')
    <h1>Organizaciones registradas</h1>
    @include('partials.alertas')

    <div class="tabla-responsive">
        <table>
            <thead><tr><th>Razón social</th><th>Correo</th><th>RUC</th><th>Registro</th><th>Estado</th><th></th></tr></thead>
            <tbody>
                @foreach($organizaciones as $o)
                    <tr>
                        <td>{{ $o->name }}</td>
                        <td>{{ $o->email }}</td>
                        <td>{{ $o->ruc ?? 'Sin dato' }}</td>
                        <td>{{ $o->created_at->format('d/m/Y') }}</td>
                        <td><span class="estado estado-{{ $o->estado_validacion === 'validada' ? 'aprobada' : $o->estado_validacion }}">{{ ucfirst($o->estado_validacion) }}</span></td>
                        <td>
                            @if($o->estado_validacion !== 'validada')
                                <form method="POST" action="{{ route('admin.organizaciones.validar', $o) }}" style="display:inline" novalidate>
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="validada">
                                    <button type="submit" class="boton boton-chico">Validar</button>
                                </form>
                            @endif
                            @if($o->estado_validacion === 'pendiente')
                                <form method="POST" action="{{ route('admin.organizaciones.validar', $o) }}" style="display:inline" novalidate>
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="decision" value="rechazada">
                                    <button type="submit" class="boton boton-chico boton-acento">Rechazar</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
