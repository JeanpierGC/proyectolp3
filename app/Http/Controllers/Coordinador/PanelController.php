<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    /** Panel del coordinador: cifras calculadas desde la base de datos. */
    public function dashboard(Request $request)
    {
        return view('coordinador.dashboard', ['resumen' => $request->user()->resumenCoordinador()]);
    }
}
