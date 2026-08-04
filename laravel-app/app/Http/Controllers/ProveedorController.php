<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
    public function index(Request $request)
    {
        $query = Proveedor::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('RUC', 'LIKE', "%$buscar%")
                  ->orWhere('DescripcionProveedor', 'LIKE', "%$buscar%");
            });
        }

        $proveedores = $query->orderBy('DescripcionProveedor')->paginate(20);
        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'RUC' => 'required|string|max:20',
            'DescripcionProveedor' => 'required|string|max:100',
            'Direccion' => 'nullable|string|max:200',
            'Telefonos' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:100',
        ]);

        $validated['EstadoProveedor'] = 'A';
        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        Proveedor::create($validated);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor creado exitosamente.');
    }

    public function edit(Proveedor $proveedore)
    {
        return view('proveedores.edit', compact('proveedore'));
    }

    public function update(Request $request, Proveedor $proveedore)
    {
        $validated = $request->validate([
            'RUC' => 'required|string|max:20',
            'DescripcionProveedor' => 'required|string|max:100',
            'Direccion' => 'nullable|string|max:200',
            'Telefonos' => 'nullable|string|max:50',
            'Email' => 'nullable|email|max:100',
        ]);

        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        $proveedore->update($validated);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroy(Proveedor $proveedore)
    {
        $proveedore->update([
            'EstadoProveedor' => 'X',
            'aud_usuario_proc' => auth()->user()->UserName ?? 'system',
            'aud_fecha_proc' => now(),
        ]);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado exitosamente.');
    }
}
