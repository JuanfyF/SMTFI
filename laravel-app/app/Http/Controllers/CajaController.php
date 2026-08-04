<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Caja;
use App\Models\ControlCaja;
use App\Models\CuadreCaja;

class CajaController extends Controller
{
    public function index()
    {
        $cajas = Caja::with('almacen')->orderBy('IdCaja')->get();
        return view('cajas.index', compact('cajas'));
    }

    public function show($id)
    {
        $caja = Caja::with('almacen')->findOrFail($id);
        $asignaciones = ControlCaja::with(['cajero', 'cuadres'])
            ->where('IdCaja', $id)
            ->orderByDesc('FechaAsignacion')
            ->paginate(20);

        return view('cajas.show', compact('caja', 'asignaciones'));
    }

    public function asignaciones(Request $request)
    {
        $query = ControlCaja::with(['caja', 'almacen', 'cajero']);

        if ($request->filled('buscar')) {
            $query->whereHas('caja', function ($q) use ($request) {
                $q->where('DescripcionCaja', 'LIKE', "%{$request->buscar}%");
            });
        }
        if ($request->filled('estado')) {
            $query->where('EstadoAsignacion', $request->estado);
        }

        $asignaciones = $query->orderByDesc('FechaAsignacion')->paginate(20);

        return view('cajas.asignaciones', compact('asignaciones'));
    }

    public function cuadre($asignacionId)
    {
        $asignacion = ControlCaja::with(['caja', 'almacen', 'cajero', 'cuadres'])->findOrFail($asignacionId);
        return view('cajas.cuadre', compact('asignacion'));
    }
}
