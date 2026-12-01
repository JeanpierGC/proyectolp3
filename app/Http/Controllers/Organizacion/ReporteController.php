<?php

namespace App\Http\Controllers\Organizacion;

use App\Http\Controllers\Admin\ReporteCsv;
use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * Reporte de las actividades de la organización que inició sesión.
     *
     * @param  Request  $request  Datos de la petición (estado opcional)
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        return view('reportes.tabla', [
            'filas' => Convocatoria::reporte($request->user()->id, $estado),
            'estado' => $estado,
            'titulo' => 'Reporte de mis actividades',
            'rutaFiltro' => route('organizacion.reportes'),
            'rutaExportar' => route('organizacion.reportes.exportar', ['estado' => $estado]),
            'conOrganizacion' => false,
        ]);
    }

    /**
     * Descarga el reporte de la organización en CSV.
     *
     * @param  Request  $request  Datos de la petición (estado opcional)
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportar(Request $request)
    {
        return ReporteCsv::descargar(Convocatoria::reporte($request->user()->id, $request->query('estado')), 'reporte-actividades.csv');
    }
}
