<?php

namespace App\Support;

use App\Models\Postulacion;

/**
 * Genera la constancia como un PDF de una sola página, sin librerías externas.
 * Un PDF es un texto con objetos numerados (catálogo, páginas, fuentes y contenido).
 */
class ConstanciaPdf
{
    /** Ancho de la página A4 horizontal en puntos. */
    private const ANCHO = 842;

    private const ALTO = 595;

    /**
     * Arma el PDF de la constancia de una postulación con asistencia.
     *
     * @param  Postulacion  $p  Postulación con asistencia confirmada
     * @return string  Contenido binario del PDF
     */
    public static function generar(Postulacion $p): string
    {
        $c = $p->convocatoria;
        $lineas = [
            ['CONSTANCIA DE VOLUNTARIADO', 26, true, 440],
            ['Se deja constancia de que', 14, false, 395],
            [$p->voluntario->name, 24, true, 355],
            ['participó como voluntario/a en la actividad', 14, false, 315],
            [$c->titulo, 20, true, 280],
            ['organizada por '.$c->organizacion->name, 14, false, 240],
            ['realizada el '.$c->fecha->format('d/m/Y').' en '.$c->lugar, 14, false, 215],
            ['con un total de '.$p->horas.' hora(s) de servicio.', 14, false, 190],
            ['Código de verificación: '.$p->codigo_constancia.'  (se comprueba en la página Verificar constancia)', 11, false, 120],
            ['VoluntaRed · Universidad de Huánuco', 11, false, 95],
        ];

        $contenido = "2 w 40 40 762 515 re S\n";
        foreach ($lineas as [$texto, $tamano, $negrita, $y]) {
            $texto = self::aWinAnsi($texto);
            $x = max(60, (self::ANCHO - strlen($texto) * $tamano * ($negrita ? 0.56 : 0.5)) / 2);
            $contenido .= sprintf("BT /%s %d Tf %.1f %d Td (%s) Tj ET\n", $negrita ? 'F2' : 'F1', $tamano, $x, $y, self::escapar($texto));
        }

        $objetos = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 '.self::ANCHO.' '.self::ALTO.'] /Contents 6 0 R /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>',
            '<< /Length '.strlen($contenido)." >>\nstream\n".$contenido.'endstream',
        ];

        $pdf = "%PDF-1.4\n";
        $posiciones = [];
        foreach ($objetos as $i => $objeto) {
            $posiciones[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$objeto."\nendobj\n";
        }
        $inicioTabla = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objetos) + 1)."\n0000000000 65535 f \n";
        foreach ($posiciones as $pos) {
            $pdf .= sprintf("%010d 00000 n \n", $pos);
        }
        $pdf .= 'trailer << /Size '.(count($objetos) + 1)." /Root 1 0 R >>\nstartxref\n".$inicioTabla."\n%%EOF";

        return $pdf;
    }

    /** Convierte el texto UTF-8 a la codificación que usa la fuente del PDF (tildes y ñ). */
    private static function aWinAnsi(string $texto): string
    {
        return mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');
    }

    /** Escapa los caracteres que tienen significado dentro de un texto de PDF. */
    private static function escapar(string $texto): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $texto);
    }
}
