@extends('layouts.app')
@section('title', 'Editar Producto')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-cube"></i> Editar Producto</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('productos.update', $producto) }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Descripción *</label>
                    <input type="text" class="form-control" name="DescripcionReferencia" value="{{ old('DescripcionReferencia', $producto->DescripcionReferencia) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Código de Barras</label>
                    <input type="text" class="form-control" name="CodigoBarra" value="{{ old('CodigoBarra', $producto->CodigoBarra) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Marca</label>
                    <select class="form-select" name="IdMarca">
                        <option value="">Seleccionar</option>
                        @foreach($marcas as $marca)
                            <option value="{{ $marca->IdMarca }}" {{ old('IdMarca', $producto->IdMarca) == $marca->IdMarca ? 'selected' : '' }}>
                                {{ $marca->NombreMarca ?? $marca->DescripcionMarca }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Categoría</label>
                    <select class="form-select" name="IdCategoria">
                        <option value="">Seleccionar</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->IdCategoria }}" {{ old('IdCategoria', $producto->IdCategoria) == $cat->IdCategoria ? 'selected' : '' }}>
                                {{ $cat->DescripcionCategoria }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Subcategoría</label>
                    <select class="form-select" name="IdSubCategoria">
                        <option value="">Seleccionar</option>
                        @foreach($subcategorias as $sub)
                            <option value="{{ $sub->IdSubCategoria }}" {{ old('IdSubCategoria', $producto->IdSubCategoria) == $sub->IdSubCategoria ? 'selected' : '' }}>
                                {{ $sub->DescripcionSubCategoria }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Costo</label>
                    <input type="number" step="0.01" class="form-control" name="Costo1" value="{{ old('Costo1', $producto->Costo1) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Precio Venta</label>
                    <input type="number" step="0.01" class="form-control" name="Pvp" value="{{ old('Pvp', $producto->Pvp) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Stock</label>
                    <input type="number" class="form-control" name="Stock" value="{{ old('Stock', $producto->Stock) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">IVA</label>
                    <select class="form-select" name="CargaIva">
                        <option value="N" {{ old('CargaIva', $producto->CargaIva) == 'N' ? 'selected' : '' }}>No</option>
                        <option value="S" {{ old('CargaIva', $producto->CargaIva) == 'S' ? 'selected' : '' }}>Sí (12%)</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
                <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
