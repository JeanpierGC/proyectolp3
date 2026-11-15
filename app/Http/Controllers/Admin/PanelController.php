<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    public function dashboard()
    {
        // Datos de ejemplo (todavía no se consulta la base de datos)
        $resumen = [
            ['titulo' => 'Organizaciones por validar', 'valor' => 3],
            ['titulo' => 'Organizaciones activas', 'valor' => 12],
            ['titulo' => 'Voluntarios registrados', 'valor' => 148],
            ['titulo' => 'Convocatorias publicadas', 'valor' => 9],
        ];

        return view('admin.dashboard', compact('resumen'));
    }

    // TABLA: organizaciones pendientes de validación
    public function organizaciones()
    {
        $organizaciones = [
            ['id' => 1, 'razon_social' => 'ONG Huallaga Limpio', 'ruc' => '20601234567', 'fecha' => '2026-10-28', 'estado' => 'Pendiente'],
            ['id' => 2, 'razon_social' => 'Asociación Amarilis Verde', 'ruc' => '20609876543', 'fecha' => '2026-10-30', 'estado' => 'Pendiente'],
            ['id' => 3, 'razon_social' => 'Grupo Juvenil San Pedro', 'ruc' => '20604561230', 'fecha' => '2026-11-01', 'estado' => 'Aprobada'],
            ['id' => 4, 'razon_social' => 'Olla Común Esperanza', 'ruc' => '20607418529', 'fecha' => '2026-11-02', 'estado' => 'Rechazada'],
        ];

        return view('admin.organizaciones', compact('organizaciones'));
    }

    // FORMULARIO: nueva habilidad para el catálogo
    public function habilidades()
    {
        $habilidades = [
            ['id' => 1, 'nombre' => 'Primeros auxilios', 'categoria' => 'Salud'],
            ['id' => 2, 'nombre' => 'Enseñanza', 'categoria' => 'Educación'],
            ['id' => 3, 'nombre' => 'Reforestación', 'categoria' => 'Medio ambiente'],
            ['id' => 4, 'nombre' => 'Fotografía', 'categoria' => 'Comunicación'],
        ];

        return view('admin.habilidades', compact('habilidades'));
    }

    public function guardarHabilidad(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:60'],
            'categoria' => ['required', 'in:Salud,Educación,Medio ambiente,Comunicación,Otros'],
        ], [], ['nombre' => 'nombre de la habilidad', 'categoria' => 'categoría']);

        // Hito 1: todavía no se guarda en la base de datos
        return back()->withInput()->with('ok', 'Datos válidos. En el siguiente hito se guardarán en la base de datos.');
    }
}
