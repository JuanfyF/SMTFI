<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MovimientoInventario;
use App\Models\Almacen;
use App\Models\Referencia;

class InventarioController extends Controller
{
    public function index(Request $request)
    {
        $query = MovimientoInventario::query();

        if ($request->filled('buscar')) {
            $query->where('Observacion', 'LIKE', "%{$request->buscar}%");
        }

        $movimientos = $query->orderBy('FechaMovimiento', 'desc')->paginate(20);
        $almacenes = Almacen::where('EstadoAlmacen', 'A')->get();

        return view('inventario.index', compact('movimientos', 'almacenes'));
    }

    public function create()
    {
        $almacenes = Almacen::where('EstadoAlmacen', 'A')->get();
        return view('inventario.create', compact('almacenes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'IdCodigoTraslado' => 'required|string|max:2',
            'IdAlmacen' => 'required|integer',
            'Observacion' => 'nullable|string',
        ]);

        $validated['FechaMovimiento'] = now();
        $validated['EstadoMovimiento'] = 'A';
        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        MovimientoInventario::create($validated);

        return redirect()->route('inventario.index')->with('success', 'Movimiento registrado exitosamente.');
    }

    public function show($id)
    {
        $movimiento = MovimientoInventario::findOrFail($id);
        return view('inventario.show', compact('movimiento'));
    }

    public function transferencia(Request $request)
    {
        $validated = $request->validate([
            'IdAlmacenOrigen' => 'required|integer',
            'IdAlmacenDestino' => 'required|integer',
            'Observacion' => 'nullable|string',
        ]);

        $validated['IdCodigoTraslado'] = 'TR';
        $validated['FechaMovimiento'] = now();
        $validated['EstadoMovimiento'] = 'A';
        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        MovimientoInventario::create($validated);

        return redirect()->route('inventario.index')->with('success', 'Transferencia registrada exitosamente.');
    }

    public function buscarProducto(Request $request)
    {
        $q = $request->q ?? '';

        $productos = Referencia::where('DescripcionReferencia', 'LIKE', "%$q%")
            ->orWhere('CodigoBarra', 'LIKE', "%$q%")
            ->orWhere('Isbn', 'LIKE', "%$q%")
            ->limit(10)
            ->get();

        return response()->json($productos);
    }
}
