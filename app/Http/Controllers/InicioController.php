<?php

namespace App\Http\Controllers;

class InicioController extends Controller
{
    // Página de bienvenida: la ven tanto invitados como usuarios autenticados.
    public function index()
    {
        $pasos = [
            ['titulo' => 'Las organizaciones publican', 'texto' => 'Indican la actividad, fecha, lugar, cupos y perfil que buscan.'],
            ['titulo' => 'Los voluntarios postulan', 'texto' => 'Crean su perfil con sus habilidades y se postulan a las convocatorias.'],
            ['titulo' => 'El coordinador aprueba', 'texto' => 'Revisa las postulaciones y registra la asistencia el día de la actividad.'],
            ['titulo' => 'Constancia automática', 'texto' => 'Al finalizar la actividad se genera la constancia de cada voluntario.'],
        ];

        return view('inicio', compact('pasos'));
    }
}
