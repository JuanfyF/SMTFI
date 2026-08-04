<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = Cliente::query();

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('CedulaRUC', 'LIKE', "%$buscar%")
                  ->orWhere('Apellidos', 'LIKE', "%$buscar%")
                  ->orWhere('Nombres', 'LIKE', "%$buscar%");
            });
        }

        $clientes = $query->orderBy('Apellidos')->paginate(20);
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'IdTipoDocumento' => 'required|integer',
            'CedulaRUC' => 'required|string|max:20',
            'Nombres' => 'required|string|max:100',
            'Apellidos' => 'required|string|max:100',
            'Telefonos' => 'nullable|string|max:50',
            'Direccion' => 'nullable|string|max:200',
            'Ciudad' => 'nullable|string|max:100',
            'Email' => 'nullable|email|max:100',
        ]);

        $validated['Estado'] = 'A';
        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        Cliente::create($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $validated = $request->validate([
            'Nombres' => 'required|string|max:100',
            'Apellidos' => 'required|string|max:100',
            'Telefonos' => 'nullable|string|max:50',
            'Direccion' => 'nullable|string|max:200',
            'Ciudad' => 'nullable|string|max:100',
            'Email' => 'nullable|email|max:100',
        ]);

        $validated['aud_usuario_proc'] = auth()->user()->UserName ?? 'system';
        $validated['aud_fecha_proc'] = now();

        $cliente->update($validated);

        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->update([
            'Estado' => 'X',
            'aud_usuario_proc' => auth()->user()->UserName ?? 'system',
            'aud_fecha_proc' => now(),
        ]);

        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado exitosamente.');
    }
}
