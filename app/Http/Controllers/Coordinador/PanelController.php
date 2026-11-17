<?php

namespace App\Http\Controllers\Coordinador;

use App\Http\Controllers\Controller;
use App\Models\User;

class PanelController extends Controller
{
    /** Panel del coordinador: cifras calculadas desde la base de datos. */
    public function dashboard()
    {
        return view('coordinador.dashboard', ['resumen' => User::resumenCoordinador()]);
    }
}
