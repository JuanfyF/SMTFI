<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Retencion;

class RetencionController extends Controller
{
    public function index(Request $request)
    {
        $query = Retencion::with(['facturaProveedor.proveedor', 'porcentajeFuente', 'porcentajeIva']);

        if ($request->filled('buscar')) {
            $query->where('NumeroCompletoFactura', 'LIKE', "%{$request->buscar}%");
        }
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->whereBetween('FechaRetencion', [$request->fecha_inicio, $request->fecha_fin]);
        }
        if ($request->filled('estado')) {
            $query->where('Estado', $request->estado);
        }

        $retenciones = $query->orderBy('FechaRetencion', 'desc')->paginate(20);

        return view('retenciones.index', compact('retenciones'));
    }

    public function show($id)
    {
        $retencion = Retencion::with(['facturaProveedor.proveedor', 'porcentajeFuente', 'porcentajeIva'])->findOrFail($id);
        return view('retenciones.show', compact('retencion'));
    }
}
