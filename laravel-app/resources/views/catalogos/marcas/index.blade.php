@extends('layouts.app')
@section('title', 'Marcas')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-tags"></i> Marcas</h2>
    <a href="{{ route('catalogos.marcas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva Marca
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar marca...">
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
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($marcas as $marca)
                <tr>
                    <td>{{ $marca->IdMarca }}</td>
                    <td>{{ $marca->DescripcionMarca }}</td>
                    <td>
                        @if($marca->EstadoMarca === 'A')
                            <span class="badge bg-success">Activo</span>
                        @elseif($marca->EstadoMarca === 'I')
                            <span class="badge bg-warning">Inactivo</span>
                        @else
                            <span class="badge bg-danger">Anulado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('catalogos.marcas.edit', $marca) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('catalogos.marcas.destroy', $marca) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Está seguro de eliminar esta marca?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No se encontraron marcas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $marcas->withQueryString()->links() }}
@endsection
