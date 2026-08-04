@extends('layouts.app')
@section('title', 'Movimiento #' . $movimiento->IdMovInventario)
@section('content')
<div class="page-header">
    <h2><i class="fas fa-eye"></i> Movimiento #{{ $movimiento->IdMovInventario }}</h2>
    <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Fecha</span>
        <span style="font-weight:500">{{ \Carbon\Carbon::parse($movimiento->FechaMovimiento)->format('d/m/Y') }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Almacén</span>
        <span style="font-weight:500">{{ $movimiento->almacen->DescripcionAlmacen ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Tipo</span>
        @if($movimiento->IdCodigoTraslado === 'E')
            <span class="badge badge-success">Entrada</span>
        @else
            <span class="badge badge-info">Salida</span>
        @endif
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Estado</span>
        @if($movimiento->EstadoMovimiento === 'A')
            <span class="badge badge-success">Activo</span>
        @else
            <span class="badge badge-danger">Anulado</span>
        @endif
    </div>
</div>

@if($movimiento->Observacion)
    <div class="mb-4">
        <span class="form-label d-block">Observación</span>
        <span>{{ $movimiento->Observacion }}</span>
    </div>
@endif

<div class="card">
    <div class="card-header"><i class="fas fa-list me-1"></i> Detalle</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Costo Prom.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimiento->detalles as $det)
                        <tr>
                            <td class="data-id">{{ $det->Secuencial }}</td>
                            <td>{{ $det->referencia->DescripcionReferencia ?? 'N/A' }}</td>
                            <td class="data-num">{{ number_format($det->Cantidad, 2) }}</td>
                            <td class="data-num">${{ number_format($det->CostoPromedio, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted)">No hay detalles</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
