<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Collection;

/** Arma la descarga CSV del reporte (la usan el administrador y la organización). */
class ReporteCsv
{
    /**
     * @param  Collection  $filas  Filas de Convocatoria::reporte()
     * @param  string  $archivo  Nombre del archivo descargado
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public static function descargar(Collection $filas, string $archivo)
    {
        return response()->streamDownload(function () use ($filas) {
            $salida = fopen('php://output', 'w');
            fwrite($salida, "\xEF\xBB\xBF"); // para que Excel lea bien las tildes
            fputcsv($salida, ['Organización', 'Actividad', 'Fecha', 'Estado', 'Postulantes', 'Aprobados', 'Asistentes', 'Horas']);
            foreach ($filas as $f) {
                fputcsv($salida, [$f->organizacion->name, $f->titulo, $f->fecha->format('d/m/Y'), $f->estado, $f->postulantes, $f->aprobados, $f->asistentes, (int) $f->horas]);
            }
            fclose($salida);
        }, $archivo, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
