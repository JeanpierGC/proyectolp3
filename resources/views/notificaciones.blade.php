@extends('layouts.app')
@section('titulo', 'Avisos')

@section('contenido')
    <h1>Mis avisos</h1>
    @include('partials.alertas')

    @if($avisos->isEmpty())
        <p class="tarjeta">No tienes avisos todavía.</p>
    @else
        <form method="POST" action="{{ route('notificaciones.leer') }}" novalidate>
            @csrf
            <button type="submit" class="boton boton-chico">Marcar todos como leídos</button>
        </form>
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Fecha</th><th>Aviso</th><th>Estado</th></tr></thead>
                <tbody>
                    @foreach($avisos as $a)
                        <tr>
                            <td>{{ $a->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $a->mensaje }}</td>
                            <td>{{ $a->leida ? 'Leído' : 'Nuevo' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
