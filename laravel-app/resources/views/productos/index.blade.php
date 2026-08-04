@extends('layouts.app')
@section('title', 'Productos')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-cube"></i> Productos</h2>
    <a href="{{ route('productos.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nuevo producto
    </a>
</div>

<div class="search-bar mb-3">
    <form method="GET">
        <div class="input-group">
            <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar por descripción, código o ISBN...">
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
                <th>Código</th>
                <th>Descripción</th>
                <th>Marca</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>IVA</th>
                <th>Estado</th>
                <th style="width:100px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $producto)
                <tr>
                    <td class="data-id">{{ $producto->CodigoBarra ?: $producto->Isbn ?: '—' }}</td>
                    <td>{{ $producto->DescripcionReferencia }}</td>
                    <td>{{ $producto->marca->NombreMarca ?? '—' }}</td>
                    <td>{{ $producto->categoria->DescripcionCategoria ?? '—' }}</td>
                    <td class="data-num">${{ number_format($producto->PrecioVenta, 2) }}</td>
                    <td>
                        @if($producto->CargaIva === 'S')
                            <span class="badge badge-info">12%</span>
                        @else
                            <span class="badge" style="background:var(--paper);color:var(--text-muted)">0%</span>
                        @endif
                    </td>
                    <td>
                        @if($producto->EstadoReferencia === 'A')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Inactivo</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-pen"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron productos
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $productos->withQueryString()->links() }}
@endsection
