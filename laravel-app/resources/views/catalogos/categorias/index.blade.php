@extends('layouts.app')
@section('title', 'Categorías')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-layer-group"></i> Categorías</h2>
    <a href="{{ route('catalogos.categorias.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva Categoría
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar categoría...">
        <button class="btn btn-outline-secondary" type="submit">
            <i class="fas fa-search"></i>
        </button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Subcategorías</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->IdCategoria }}</td>
                    <td>{{ $categoria->DescripcionCategoria }}</td>
                    <td>
                        <span class="badge bg-info">{{ $categoria->subcategorias->count() }}</span>
                    </td>
                    <td>
                        @if($categoria->EstadoCategoria === 'A')
                            <span class="badge bg-success">Activo</span>
                        @elseif($categoria->EstadoCategoria === 'I')
                            <span class="badge bg-warning">Inactivo</span>
                        @else
                            <span class="badge bg-danger">Anulado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('catalogos.categorias.edit', $categoria) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('catalogos.categorias.destroy', $categoria) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Está seguro de eliminar esta categoría?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No se encontraron categorías</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $categorias->withQueryString()->links() }}
@endsection
