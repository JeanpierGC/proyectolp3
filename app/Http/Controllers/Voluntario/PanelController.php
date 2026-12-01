<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    /**
     * Panel del voluntario: cifras calculadas desde la base de datos.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function dashboard(Request $request)
    {
        $usuario = $request->user();

        return view('voluntario.dashboard', [
            'resumen' => $usuario->resumenVoluntario(),
            'proximas' => $usuario->postulaciones()->with('convocatoria')->where('estado', 'aprobada')->get(),
        ]);
    }
}
