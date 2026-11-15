<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Después de iniciar sesión, cada usuario va al dashboard de su tipo.
    public function index(Request $request)
    {
        return match ($request->user()->rol) {
            'admin' => redirect()->route('admin.dashboard'),
            'organizacion' => redirect()->route('organizacion.dashboard'),
            'coordinador' => redirect()->route('coordinador.dashboard'),
            default => redirect()->route('voluntario.dashboard'),
        };
    }
}
