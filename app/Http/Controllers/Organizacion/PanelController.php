<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    /** Panel de la organización: cifras calculadas desde la base de datos. */
    public function dashboard(Request $request)
    {
        $usuario = $request->user();

        return view('organizacion.dashboard', [
            'resumen' => $usuario->resumenOrganizacion(),
            'validada' => $usuario->estaValidada(),
            'estado' => $usuario->estado_validacion,
        ]);
    }
}
