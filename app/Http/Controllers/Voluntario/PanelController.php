<?php

namespace App\Http\Controllers\Voluntario;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function dashboard()
    {
        $resumen = [
            ['titulo' => 'Postulaciones enviadas', 'valor' => 3],
            ['titulo' => 'Actividades aprobadas', 'valor' => 1],
            ['titulo' => 'Horas acumuladas', 'valor' => 12],
            ['titulo' => 'Constancias', 'valor' => 1],
        ];

        return view('voluntario.dashboard', compact('resumen'));
    }

    // FORMULARIO: perfil del voluntario
    public function perfil()
    {
        return view('voluntario.perfil');
    }

    public function guardarPerfil(Request $request)
    {
        $request->validate([
            'dni' => ['required', 'digits:8'],
            'telefono' => ['required', 'digits:9'],
            'distrito' => ['required', 'string', 'max:60'],
            'habilidades' => ['required', 'array', 'min:1'],
            'disponibilidad' => ['required', 'in:Mañanas,Tardes,Fines de semana'],
        ], [], ['dni' => 'DNI', 'telefono' => 'teléfono', 'distrito' => 'distrito', 'habilidades' => 'habilidades', 'disponibilidad' => 'disponibilidad']);

        return back()->withInput()->with('ok', 'Datos válidos. En el siguiente hito el perfil se guardará en la base de datos.');
    }
}
