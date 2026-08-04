@extends('layouts.app')
@section('title', 'Nota de Venta #' . $nota->IdNotaVenta)
@section('content')
<div class="page-header">
    <h2><i class="fas fa-eye"></i> Nota de Venta #{{ $nota->IdNotaVenta }}</h2>
    <a href="{{ route('notas-venta.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Fecha</span>
        <span style="font-weight:500">{{ \Carbon\Carbon::parse($nota->Fecha)->format('d/m/Y') }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Cliente</span>
        <span style="font-weight:500">{{ $nota->cliente->Nombres ?? 'N/A' }} {{ $nota->cliente->Apellidos ?? '' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Cédula/RUC</span>
        <span style="font-weight:500">{{ $nota->cliente->CedulaRUC ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Almacén</span>
        <span style="font-weight:500">{{ $nota->almacen->DescripcionAlmacen ?? 'N/A' }}</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Subtotal</span>
        <span style="font-weight:500">${{ number_format($nota->Subtotal, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Descuento</span>
        <span style="font-weight:500">${{ number_format($nota->Descuento, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">IVA</span>
        <span style="font-weight:500">${{ number_format($nota->Iva, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Total</span>
        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.25rem;color:var(--ink)">
            ${{ number_format($nota->Total, 2) }}
        </span>
    </div>
</div>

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
                        <th>Precio</th>
                        <th>Descuento</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nota->detalles as $det)
                        <tr>
                            <td class="data-id">{{ $loop->iteration }}</td>
                            <td>{{ $det->producto->DescripcionReferencia ?? 'N/A' }}</td>
                            <td class="data-num">{{ number_format($det->Cantidad, 2) }}</td>
                            <td class="data-num">${{ number_format($det->Precio, 2) }}</td>
                            <td class="data-num">${{ number_format($det->Descuento, 2) }}</td>
                            <td class="data-num" style="font-weight:600">${{ number_format($det->TotalLinea, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color:var(--text-muted)">
                                No hay detalles
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
