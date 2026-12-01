<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Convocatoria;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    /**
     * Reporte global de voluntarios por actividad, con filtro por estado.
     *
     * @param  Request  $request  Datos de la petición (estado opcional)
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $estado = $request->query('estado');

        return view('reportes.tabla', [
            'filas' => Convocatoria::reporte(null, $estado),
            'estado' => $estado,
            'titulo' => 'Reporte general de actividades',
            'rutaFiltro' => route('admin.reportes'),
            'rutaExportar' => route('admin.reportes.exportar', ['estado' => $estado]),
            'conOrganizacion' => true,
        ]);
    }

    /**
     * Descarga el mismo reporte en un archivo CSV que abre Excel.
     *
     * @param  Request  $request  Datos de la petición (estado opcional)
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportar(Request $request)
    {
        return ReporteCsv::descargar(Convocatoria::reporte(null, $request->query('estado')), 'reporte-general.csv');
    }
}
