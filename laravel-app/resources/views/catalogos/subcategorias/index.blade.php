@extends('layouts.app')
@section('title', 'Subcategorías')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-sitemap"></i> Subcategorías</h2>
    <a href="{{ route('catalogos.subcategorias.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva Subcategoría
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="row g-2">
        <div class="col-md-8">
            <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar subcategoría...">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="categoria">
                <option value="">Todas las categorías</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->IdCategoria }}" {{ request('categoria') == $cat->IdCategoria ? 'selected' : '' }}>
                        {{ $cat->DescripcionCategoria }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <button class="btn btn-outline-secondary w-100" type="submit">
                <i class="fas fa-search"></i>
            </button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Subcategoría</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subcategorias as $sub)
                <tr>
                    <td>{{ $sub->IdSubCategoria }}</td>
                    <td>{{ $sub->DescripcionSubCategoria }}</td>
                    <td>{{ $sub->categoria->DescripcionCategoria ?? '-' }}</td>
                    <td>
                        @if($sub->EstadoSubCategoria === 'A')
                            <span class="badge bg-success">Activo</span>
                        @elseif($sub->EstadoSubCategoria === 'I')
                            <span class="badge bg-warning">Inactivo</span>
                        @else
                            <span class="badge bg-danger">Anulado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('catalogos.subcategorias.edit', $sub) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('catalogos.subcategorias.destroy', $sub) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Está seguro de eliminar esta subcategoría?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No se encontraron subcategorías</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $subcategorias->withQueryString()->links() }}
@endsection
