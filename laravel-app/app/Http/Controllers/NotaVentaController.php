<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NotaVenta;

class NotaVentaController extends Controller
{
    public function index(Request $request)
    {
        $query = NotaVenta::with(['almacen', 'cliente']);

        if ($request->filled('buscar')) {
            $query->whereHas('cliente', function ($q) use ($request) {
                $q->where('Nombres', 'LIKE', "%{$request->buscar}%")
                  ->orWhere('CedulaRUC', 'LIKE', "%{$request->buscar}%");
            });
        }
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('Fecha', [$request->fecha_inicio, $request->fecha_fin]);
        }

        $notas = $query->orderBy('Fecha', 'desc')->paginate(20);

        return view('notas-venta.index', compact('notas'));
    }

    public function show($id)
    {
        $nota = NotaVenta::with(['almacen', 'cliente', 'detalles.producto'])->findOrFail($id);
        return view('notas-venta.show', compact('nota'));
    }
}
