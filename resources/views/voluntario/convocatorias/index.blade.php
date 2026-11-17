@extends('layouts.app')
@section('titulo', 'Convocatorias')

@section('contenido')
    <h1>Convocatorias disponibles</h1>
    @include('partials.alertas')

    <form method="GET" action="{{ route('voluntario.convocatorias') }}" class="tarjeta" novalidate>
        <div class="dos-columnas">
            <div class="campo">
                <label for="texto">Buscar por título o lugar</label>
                <input type="text" id="texto" name="texto" value="{{ $texto }}" placeholder="Ej: río, Amarilis">
            </div>
            <div class="campo">
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas</option>
                    @foreach($categorias as $c)
                        <option value="{{ $c }}" @selected($categoria === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button type="submit" class="boton">Buscar</button>
        <a href="{{ route('voluntario.convocatorias') }}" class="boton boton-acento">Limpiar</a>
    </form>

    @if($convocatorias->isEmpty())
        <p class="tarjeta">No se encontraron convocatorias con esos datos.</p>
    @else
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Actividad</th><th>Organización</th><th>Categoría</th><th>Fecha</th><th>Lugar</th><th>Cupos libres</th><th></th></tr></thead>
                <tbody>
                    @foreach($convocatorias as $c)
                        <tr>
                            <td>{{ $c->titulo }}</td>
                            <td>{{ $c->organizacion->name }}</td>
                            <td>{{ $c->categoria }}</td>
                            <td>{{ $c->fecha->format('d/m/Y') }}</td>
                            <td>{{ $c->lugar }}</td>
                            <td>{{ $c->cuposDisponibles() }}</td>
                            <td><a href="{{ route('voluntario.convocatorias.show', $c) }}" class="boton boton-chico">Ver y postular</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
