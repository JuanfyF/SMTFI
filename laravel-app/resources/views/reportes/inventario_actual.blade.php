@extends('layouts.app')
@section('title', 'Inventario Actual')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-boxes"></i> Inventario Actual</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Almacén</label>
                    <select class="form-select" name="almacen">
                        <option value="">Todos los almacenes</option>
                        @foreach(\App\Models\Almacen::where('EstadoAlmacen', 'A')->orderBy('DescripcionAlmacen')->get() as $alm)
                            <option value="{{ $alm->IdAlmacen }}" {{ request('almacen') == $alm->IdAlmacen ? 'selected' : '' }}>
                                {{ $alm->DescripcionAlmacen }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Categoría</label>
                    <select class="form-select" name="categoria">
                        <option value="">Todas las categorías</option>
                        @foreach(\App\Models\Categoria::where('EstadoCategoria', 'A')->orderBy('DescripcionCategoria')->get() as $cat)
                            <option value="{{ $cat->IdCategoria }}" {{ request('categoria') == $cat->IdCategoria ? 'selected' : '' }}>
                                {{ $cat->DescripcionCategoria }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Código</th>
                <th>Producto</th>
                <th>Marca</th>
                <th>Categoría</th>
                <th>Almacén</th>
                <th>Cantidad</th>
                <th>Costo Unit.</th>
                <th>PVP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productos as $prod)
                <tr>
                    <td class="data-id">{{ $prod->CodigoBarra ?? '—' }}</td>
                    <td>{{ $prod->DescripcionReferencia }}</td>
                    <td>{{ $prod->DescripcionMarca ?? '—' }}</td>
                    <td>{{ $prod->DescripcionCategoria ?? '—' }}</td>
                    <td>{{ $prod->DescripcionAlmacen }}</td>
                    <td>
                        @if($prod->Cantidad <= 0)
                            <span class="stock-dot out"></span><span class="stock-label out">{{ number_format($prod->Cantidad, 2) }}</span>
                        @elseif($prod->Cantidad <= 5)
                            <span class="stock-dot low"></span><span class="stock-label low">{{ number_format($prod->Cantidad, 2) }}</span>
                        @else
                            <span class="stock-dot ok"></span><span class="stock-label ok">{{ number_format($prod->Cantidad, 2) }}</span>
                        @endif
                    </td>
                    <td class="data-num">${{ number_format($prod->CostoPromedio ?? $prod->Costo1 ?? 0, 2) }}</td>
                    <td class="data-num" style="font-weight:600">${{ number_format($prod->Pvp ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-4" style="color:var(--text-muted)">No hay productos en inventario</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $productos->withQueryString()->links() }}
@endsection
