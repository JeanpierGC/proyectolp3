<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    /**
     * Bandeja de avisos del usuario que inició sesión.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        return view('notificaciones', ['avisos' => $request->user()->notificaciones()->get()]);
    }

    /**
     * Marca como leídos todos los avisos del usuario.
     *
     * @param  Request  $request  Datos de la petición
     * @return \Illuminate\Http\RedirectResponse
     */
    public function leerTodas(Request $request)
    {
        $request->user()->notificaciones()->where('leida', false)->update(['leida' => true]);

        return back()->with('ok', 'Marcaste todos los avisos como leídos.');
    }
}
