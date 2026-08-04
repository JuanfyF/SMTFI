<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Movta;
use App\Models\Cliente;
use App\Models\Referencia;

class FacturacionController extends Controller
{
    public function index(Request $request)
    {
        $query = Movta::with(['cliente', 'almacen']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('cliente', function ($q) use ($buscar) {
                $q->where('CedulaRUC', 'LIKE', "%$buscar%")
                  ->orWhere('Nombres', 'LIKE', "%$buscar%")
                  ->orWhere('Apellidos', 'LIKE', "%$buscar%");
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('Fecha', $request->fecha);
        }

        $facturas = $query->orderBy('Fecha', 'desc')->paginate(20);
        return view('facturacion.index', compact('facturas'));
    }

    public function create()
    {
        return view('facturacion.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'IdCliente' => 'required|integer',
            'items' => 'required|array|min:1',
            'formas_pago' => 'required|array|min:1',
        ]);

        $subtotal = 0;
        $iva = 0;
        $descuento = 0;

        foreach ($request->items as $item) {
            $cant = $item['Cantidad'] ?? 0;
            $precio = $item['Precio'] ?? 0;
            $desc = $item['Descuento'] ?? 0;
            $cargaIva = $item['CargaIva'] ?? 'N';
            $sub = ($cant * $precio) - $desc;
            $imp = $cargaIva === 'S' ? $sub * 0.12 : 0;
            $subtotal += $sub;
            $iva += $imp;
            $descuento += $desc;
        }

        $total = $subtotal + $iva;

        DB::transaction(function () use ($subtotal, $iva, $descuento, $total, $request) {
            Movta::create([
                'TipDoc' => 'FA',
                'Caja' => session('idalmacen', 1),
                'Fecha' => now(),
                'SubTotal' => $subtotal,
                'Descuento' => $descuento,
                'Impuesto' => $iva,
                'Total' => $total,
                'IdAlmacen' => session('idalmacen', 1),
                'IdCliente' => $request->IdCliente,
                'Estado' => 'A',
                'aud_usuario_proc' => auth()->user()->UserName ?? 'system',
                'aud_fecha_proc' => now(),
            ]);
        });

        return redirect()->route('facturacion.index')->with('success', 'Factura guardada exitosamente.');
    }

    public function show($id)
    {
        $factura = Movta::with(['cliente', 'almacen', 'detalles.referencia'])->findOrFail($id);
        return view('facturacion.show', compact('factura'));
    }

    public function buscarCliente(Request $request)
    {
        $q = $request->q ?? '';
        $clientes = Cliente::where('CedulaRUC', 'LIKE', "%$q%")
            ->orWhere('Nombres', 'LIKE', "%$q%")
            ->orWhere('Apellidos', 'LIKE', "%$q%")
            ->limit(10)
            ->get();
        return response()->json($clientes);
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
