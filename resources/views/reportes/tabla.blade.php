@extends('layouts.app')
@section('titulo', 'Reportes')

@section('contenido')
    <h1>{{ $titulo }}</h1>
    @include('partials.alertas')

    <form method="GET" action="{{ $rutaFiltro }}" class="tarjeta" novalidate>
        <div class="campo">
            <label for="estado">Estado de la actividad</label>
            <select id="estado" name="estado">
                <option value="">Todas</option>
                @foreach(['abierta', 'cerrada', 'finalizada'] as $e)
                    <option value="{{ $e }}" @selected($estado === $e)>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="boton">Filtrar</button>
        <a href="{{ $rutaExportar }}" class="boton boton-acento">Descargar para Excel (CSV)</a>
    </form>

    @if($filas->isEmpty())
        <p class="tarjeta">No hay actividades con ese filtro.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead>
                    <tr>
                        @if($conOrganizacion)<th>Organización</th>@endif
                        <th>Actividad</th><th>Fecha</th><th>Estado</th><th>Postulantes</th><th>Aprobados</th><th>Asistentes</th><th>Horas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($filas as $f)
                        <tr>
                            @if($conOrganizacion)<td>{{ $f->organizacion->name }}</td>@endif
                            <td>{{ $f->titulo }}</td>
                            <td>{{ $f->fecha->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($f->estado) }}</td>
                            <td>{{ $f->postulantes }}</td>
                            <td>{{ $f->aprobados }}</td>
                            <td>{{ $f->asistentes }}</td>
                            <td>{{ (int) $f->horas }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
