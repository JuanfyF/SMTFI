@extends('layouts.app')
@section('title', 'Clientes')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-users"></i> Clientes</h2>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo cliente
    </a>
</div>

<div class="search-bar mb-3">
    <form method="GET">
        <div class="input-group">
            <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por cédula, nombre o apellido...">
            <button class="btn" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Cédula/RUC</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Estado</th>
                <th style="width:100px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($clientes as $cliente)
                <tr>
                    <td class="data-id">{{ $cliente->CedulaRUC }}</td>
                    <td>{{ $cliente->Nombres }}</td>
                    <td>{{ $cliente->Apellidos }}</td>
                    <td>{{ $cliente->Telefonos ?: '—' }}</td>
                    <td>{{ $cliente->Ciudad ?: '—' }}</td>
                    <td>
                        @if($cliente->Estado === 'A')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-pen"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron clientes
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $clientes->withQueryString()->links() }}
@endsection
