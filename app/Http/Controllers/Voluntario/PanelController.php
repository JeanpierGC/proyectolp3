<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function dashboard(Request $request)
    {
        $usuario = $request->user();

        return view('voluntario.dashboard', [
            'resumen' => $usuario->resumenVoluntario(),
            'proximas' => $usuario->postulaciones()->with('convocatoria')->where('estado', 'aprobada')->get(),
        ]);
    }
}
