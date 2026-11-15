<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use App\Models\Postulacion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    public const HABILIDADES = ['Primeros auxilios', 'Enseñanza', 'Reforestación', 'Fotografía'];

    // FORMULARIO: muestra los datos guardados del voluntario
    public function edit(Request $request)
    {
        return view('voluntario.perfil', [
            'usuario' => $request->user(),
            'habilidades' => self::HABILIDADES,
            'disponibilidades' => Postulacion::DISPONIBILIDADES,
        ]);
    }

    // GUARDAR: valida y actualiza el perfil en la base de datos
    public function update(Request $request)
    {
        $usuario = $request->user();

        $datos = $request->validate([
            'dni' => ['required', 'digits:8', Rule::unique('users', 'dni')->ignore($usuario->id)],
            'telefono' => ['required', 'digits:9'],
            'distrito' => ['required', 'string', 'max:60'],
            'habilidades' => ['required', 'array', 'min:1'],
            'habilidades.*' => [Rule::in(self::HABILIDADES)],
            'disponibilidad' => ['required', Rule::in(Postulacion::DISPONIBILIDADES)],
        ], [], ['dni' => 'DNI', 'telefono' => 'teléfono', 'distrito' => 'distrito', 'habilidades' => 'habilidades', 'disponibilidad' => 'disponibilidad']);

        $usuario->update($datos);

        return redirect()->route('voluntario.perfil')->with('ok', 'Tu perfil se guardó correctamente.');
    }
}
