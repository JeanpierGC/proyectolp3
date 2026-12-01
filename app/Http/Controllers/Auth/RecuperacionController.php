<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class RecuperacionController extends Controller
{
    /**
     * Muestra el formulario donde se pide el correo para recuperar la contraseña.
     *
     * @return \Illuminate\View\View
     */
    public function solicitar()
    {
        return view('auth.olvide');
    }

    /**
     * Envía el enlace de recuperación. Responde igual exista o no el correo, para no revelar cuentas.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function enviar(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        return back()->with('ok', 'Si el correo está registrado, te enviamos un enlace para crear una contraseña nueva.');
    }

    /**
     * Muestra el formulario para escribir la contraseña nueva.
     *
     * @param  Request  $request  Datos de la petición
     * @param  string  $token  Token que llegó en el enlace del correo
     * @return \Illuminate\View\View
     */
    public function formulario(Request $request, string $token)
    {
        return view('auth.restablecer', ['token' => $token, 'email' => $request->query('email')]);
    }

    /**
     * Valida el token y guarda la contraseña nueva (siempre cifrada).
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function guardar(Request $request)
    {
        $datos = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], ['password' => 'contraseña']);

        $estado = Password::reset($datos, function (User $usuario, string $password) {
            $usuario->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
            event(new PasswordReset($usuario));
        });

        if ($estado !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => 'El enlace no es válido o ya venció. Pide uno nuevo.'])->onlyInput('email');
        }

        return redirect()->route('login')->with('ok', 'Tu contraseña se cambió. Ya puedes iniciar sesión.');
    }
}
