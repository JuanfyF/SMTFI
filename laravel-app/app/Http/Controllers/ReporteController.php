<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Movta;
use App\Models\Cliente;
use App\Models\Referencia;
use App\Models\Stock;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function ventasPorFecha(Request $request)
    {
        $ventas = null;
        $totales = ['cantidad' => 0, 'ventas' => 0, 'iva' => 0];

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $ventas = Movta::select(
                    'Fecha as FechaMov',
                    DB::raw('COUNT(*) as cantidad'),
                    DB::raw('SUM(Total) as total_ventas'),
                    DB::raw('SUM(Impuesto) as total_iva')
                )
                ->whereBetween('Fecha', [$request->fecha_inicio, $request->fecha_fin])
                ->groupBy('Fecha')
                ->orderBy('Fecha')
                ->get();

            $totales['cantidad'] = $ventas->sum('cantidad');
            $totales['ventas'] = $ventas->sum('total_ventas');
            $totales['iva'] = $ventas->sum('total_iva');
        }

        return view('reportes.ventas_por_fecha', compact('ventas', 'totales'));
    }

    public function ventasPorCliente(Request $request)
    {
        $ventas = null;

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $ventas = Movta::select(
                    'IdCliente',
                    DB::raw('COUNT(*) as cantidad'),
                    DB::raw('SUM(Total) as total_ventas')
                )
                ->whereBetween('Fecha', [$request->fecha_inicio, $request->fecha_fin])
                ->groupBy('IdCliente')
                ->orderByDesc('total_ventas')
                ->get()
                ->each(function ($v) {
                    $v->cliente = Cliente::where('IdCliente', $v->IdCliente)->first();
                });
        }

        return view('reportes.ventas_por_cliente', compact('ventas'));
    }

    public function productosMasVendidos(Request $request)
    {
        $productos = null;

        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $productos = DB::table('movref')
                ->join('movta', 'movref.IdMov', '=', 'movta.IdMov')
                ->join('referencias', 'movref.IdReferencia', '=', 'referencias.IdReferencia')
                ->select(
                    'referencias.IdReferencia',
                    'referencias.DescripcionReferencia',
                    DB::raw('SUM(movref.Cantidad) as total_vendido'),
                    DB::raw('SUM(movref.TotalLinea) as total_ventas')
                )
                ->whereBetween('movta.Fecha', [$request->fecha_inicio, $request->fecha_fin])
                ->groupBy('referencias.IdReferencia', 'referencias.DescripcionReferencia')
                ->orderByDesc('total_vendido')
                ->limit(20)
                ->get();
        }

        return view('reportes.productos_mas_vendidos', compact('productos'));
    }

    public function inventarioActual(Request $request)
    {
        $query = DB::table('stock')
            ->join('referencias', 'stock.IdReferencia', '=', 'referencias.IdReferencia')
            ->leftJoin('marcas', 'referencias.IdMarca', '=', 'marcas.IdMarca')
            ->leftJoin('categorias', 'referencias.IdCategoria', '=', 'categorias.IdCategoria')
            ->leftJoin('almacenes', 'stock.IdAlmacen', '=', 'almacenes.IdAlmacen')
            ->select(
                'referencias.CodigoBarra',
                'referencias.DescripcionReferencia',
                'marcas.DescripcionMarca',
                'categorias.DescripcionCategoria',
                'almacenes.DescripcionAlmacen',
                'stock.Stock as Cantidad',
                'referencias.Costo1',
                'referencias.Pvp'
            )
            ->where('stock.Stock', '>', 0);

        if ($request->filled('almacen')) {
            $query->where('stock.IdAlmacen', $request->almacen);
        }
        if ($request->filled('categoria')) {
            $query->where('referencias.IdCategoria', $request->categoria);
        }

        $productos = $query->orderBy('referencias.DescripcionReferencia')->paginate(30);

        return view('reportes.inventario_actual', compact('productos'));
    }

    public function estadoCuenta(Request $request)
    {
        $cliente = null;
        $cuentas = collect();
        $totalPendiente = 0;

        if ($request->filled('IdCliente')) {
            $cliente = Cliente::where('IdCliente', $request->IdCliente)->first();

            $cuentas = DB::table('ctasxcobrar')
                ->where('IdCliente', $request->IdCliente)
                ->get();

            $totalPendiente = $cuentas->where('Estado', 'P')->sum('ValorFactura');
        }

        return view('reportes.estado_cuenta_cliente', compact('cliente', 'cuentas', 'totalPendiente'));
    }
}
