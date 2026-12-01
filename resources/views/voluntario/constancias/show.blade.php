@extends('layouts.app')
@section('titulo', 'Constancia de voluntariado')

@section('contenido')
    <p><a href="{{ route('voluntario.constancias') }}">&larr; Volver a mis constancias</a></p>
    <div class="tarjeta centro" style="padding:40px">
        <h2>Constancia de voluntariado</h2>
        <p>Se deja constancia de que</p>
        <h1>{{ $postulacion->voluntario->name }}</h1>
        <p>participó como voluntario/a en la actividad</p>
        <h2>{{ $postulacion->convocatoria->titulo }}</h2>
        <p>organizada por <strong>{{ $postulacion->convocatoria->organizacion->name }}</strong>,
           realizada el {{ $postulacion->convocatoria->fecha->format('d/m/Y') }} en {{ $postulacion->convocatoria->lugar }},
           con un total de <strong>{{ $postulacion->horas }} hora(s)</strong> de servicio.</p>
        <p class="nota">Constancia N.° {{ str_pad($postulacion->id, 5, '0', STR_PAD_LEFT) }} · Código de verificación: <strong>{{ $postulacion->codigo_constancia }}</strong></p>
    </div>
    <p class="centro"><a href="{{ route('voluntario.constancias.pdf', $postulacion) }}" class="boton">Descargar PDF</a> <button type="button" class="boton boton-acento" onclick="window.print()">Imprimir</button></p>
@endsection
