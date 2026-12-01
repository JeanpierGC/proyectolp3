<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegistroController extends Controller
{
    /**
     * Muestra el formulario de registro.
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.registro');
    }

    /**
     * Valida el registro y crea la cuenta (la organización queda pendiente de validación).
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            // Solo se pueden registrar solos los voluntarios y las organizaciones.
            // El administrador y los coordinadores los crea el sistema.
            'rol' => ['required', 'in:voluntario,organizacion'],
            // Las organizaciones deben indicar su RUC y quedan pendientes hasta que el administrador las valide
            'ruc' => ['required_if:rol,organizacion', 'nullable', 'digits:11'],
        ], ['ruc.required_if' => 'El RUC es obligatorio para las organizaciones.'], ['ruc' => 'RUC']);

        $datos['estado_validacion'] = $datos['rol'] === 'organizacion' ? 'pendiente' : 'validada';
        if ($datos['rol'] !== 'organizacion') {
            $datos['ruc'] = null;
        }

        $usuario = User::create($datos);

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
