<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class PanelController extends Controller
{
    /** Panel del administrador: cifras calculadas desde la base de datos. */
    public function dashboard()
    {
        return view('admin.dashboard', ['resumen' => User::resumenAdmin()]);
    }
}
