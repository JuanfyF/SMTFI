<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Referencia;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\SubCategoria;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $query = Referencia::with(['marca', 'categoria']);

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('CodigoBarra', 'LIKE', "%$buscar%")
                  ->orWhere('DescripcionReferencia', 'LIKE', "%$buscar%")
                  ->orWhere('Isbn', 'LIKE', "%$buscar%");
            });
        }

        $productos = $query->orderBy('DescripcionReferencia')->paginate(20);
        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $marcas = Marca::where('EstadoMarca', 'A')->get();
        $categorias = Categoria::where('EstadoCategoria', 'A')->get();
        $subcategorias = SubCategoria::where('EstadoSubCategoria', 'A')->get();
        return view('productos.create', compact('marcas', 'categorias', 'subcategorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'DescripcionReferencia' => 'required|string|max:200',
            'CodigoBarra' => 'nullable|string|max:50',
            'IdMarca' => 'nullable|integer',
            'IdCategoria' => 'nullable|integer',
            'IdSubCategoria' => 'nullable|integer',
            'Costo1' => 'nullable|numeric',
            'Pvp' => 'nullable|numeric',
            'Stock' => 'nullable|integer',
        ]);

        $validated['Estado'] = 'A';
        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        Referencia::create($validated);

        return redirect()->route('productos.index')->with('success', 'Producto creado exitosamente.');
    }

    public function edit(Referencia $producto)
    {
        $marcas = Marca::where('EstadoMarca', 'A')->get();
        $categorias = Categoria::where('EstadoCategoria', 'A')->get();
        $subcategorias = SubCategoria::where('EstadoSubCategoria', 'A')->get();
        return view('productos.edit', compact('producto', 'marcas', 'categorias', 'subcategorias'));
    }

    public function update(Request $request, Referencia $producto)
    {
        $validated = $request->validate([
            'DescripcionReferencia' => 'required|string|max:200',
            'CodigoBarra' => 'nullable|string|max:50',
            'IdMarca' => 'nullable|integer',
            'IdCategoria' => 'nullable|integer',
            'Costo1' => 'nullable|numeric',
            'Pvp' => 'nullable|numeric',
            'Stock' => 'nullable|integer',
        ]);

        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        $producto->update($validated);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente.');
    }

    public function destroy(Referencia $producto)
    {
        $producto->update([
            'Estado' => 'X',
            'aud_usuario_proc' => auth()->user()->UserName ?? 'system',
            'aud_fecha_proc' => now(),
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }
}
