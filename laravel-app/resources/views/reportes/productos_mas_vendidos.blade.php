@extends('layouts.app')
@section('title', 'Productos Más Vendidos')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-fire"></i> Productos Más Vendidos</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Fecha Inicio *</label>
                    <input type="date" class="form-control" name="fecha_inicio" value="{{ request('fecha_inicio') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Fecha Fin *</label>
                    <input type="date" class="form-control" name="fecha_fin" value="{{ request('fecha_fin') }}" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fas fa-search"></i> Generar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($productos))
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Unidades Vendidas</th>
                    <th>Total Ventas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $i => $prod)
                    <tr>
                        <td class="data-id">{{ $i + 1 }}</td>
                        <td>{{ $prod->DescripcionReferencia }}</td>
                        <td class="data-num">{{ number_format($prod->total_vendido, 0) }}</td>
                        <td class="data-num" style="font-weight:600">${{ number_format($prod->total_ventas, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted)">No hay productos vendidos en el rango seleccionado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
