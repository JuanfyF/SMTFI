@extends('layouts.app')
@section('title', 'Retención #' . $retencion->IdRetencion)
@section('content')
<div class="page-header">
    <h2><i class="fas fa-eye"></i> Retención #{{ $retencion->IdRetencion }}</h2>
    <a href="{{ route('retenciones.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Nº Factura</span>
        <span style="font-weight:500">{{ $retencion->NumeroCompletoFactura ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Proveedor</span>
        <span style="font-weight:500">{{ $retencion->facturaProveedor->proveedor->DescripcionProveedor ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Fecha Retención</span>
        <span style="font-weight:500">{{ \Carbon\Carbon::parse($retencion->FechaRetencion)->format('d/m/Y') }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Estado</span>
        @if($retencion->Estado === 'A')
            <span class="badge badge-success">Activo</span>
        @else
            <span class="badge badge-danger">Anulado</span>
        @endif
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Subtotal</span>
        <span style="font-weight:500">${{ number_format($retencion->SubTotal, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">IVA</span>
        <span style="font-weight:500">${{ number_format($retencion->Iva, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Ret. Fuente ({{ $retencion->porcentajeFuente->PorcentajeRetencionFuente ?? '' }}%)</span>
        <span style="font-weight:500">${{ number_format($retencion->ValorRetenidoFuente, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Ret. IVA ({{ $retencion->porcentajeIva->PorcentajeRetencionIva ?? '' }}%)</span>
        <span style="font-weight:500">${{ number_format($retencion->ValorRetenidoIva, 2) }}</span>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <span class="form-label mb-0">TOTAL RETENIDO</span>
            <span style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:1.5rem;color:var(--ink)">
                ${{ number_format($retencion->Total, 2) }}
            </span>
        </div>
    </div>
</div>
@endsection
