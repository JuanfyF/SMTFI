@extends('layouts.app')
@section('title', 'Proveedores')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-truck"></i> Proveedores</h2>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo proveedor
    </a>
</div>

<div class="search-bar mb-3">
    <form method="GET">
        <div class="input-group">
            <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por RUC o razón social...">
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
                <th>RUC</th>
                <th>Razón Social</th>
                <th>Dirección</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th style="width:100px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $proveedor)
                <tr>
                    <td class="data-id">{{ $proveedor->RUC }}</td>
                    <td>{{ $proveedor->DescripcionProveedor }}</td>
                    <td>{{ $proveedor->Direccion ?: '—' }}</td>
                    <td>{{ $proveedor->Email ?: '—' }}</td>
                    <td>{{ $proveedor->Telefonos ?: '—' }}</td>
                    <td>
                        @if($proveedor->EstadoProveedor === 'A')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('proveedores.edit', $proveedor) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-pen"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron proveedores
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $proveedores->withQueryString()->links() }}
@endsection
