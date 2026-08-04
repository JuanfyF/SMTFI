@extends('layouts.app')
@section('title', 'Cuadre de Caja #' . $asignacion->IdAsignacion)
@section('content')
<div class="page-header">
    <h2><i class="fas fa-receipt"></i> Cuadre #{{ $asignacion->IdAsignacion }}</h2>
    <a href="{{ route('cajas.asignaciones') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Caja</span>
        <span style="font-weight:500">{{ $asignacion->caja->DescripcionCaja ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Almacén</span>
        <span style="font-weight:500">{{ $asignacion->almacen->DescripcionAlmacen ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Cajero</span>
        <span style="font-weight:500">{{ $asignacion->cajero->NombresUsuario ?? 'N/A' }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Fecha Asignación</span>
        <span style="font-weight:500">{{ \Carbon\Carbon::parse($asignacion->FechaAsignacion)->format('d/m/Y') }}</span>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <span class="form-label d-block">Base</span>
        <span style="font-weight:500">${{ number_format($asignacion->Base, 2) }}</span>
    </div>
    <div class="col-md-3">
        <span class="form-label d-block">Estado</span>
        @if($asignacion->EstadoAsignacion === 'A')
            <span class="badge badge-success">Activa</span>
        @else
            <span class="badge badge-danger">Cerrada</span>
        @endif
    </div>
</div>

@if($asignacion->cuadres->count())
    <div class="card">
        <div class="card-header"><i class="fas fa-receipt me-1"></i> Cuadres</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tipo</th>
                            <th>Fecha</th>
                            <th>Efectivo</th>
                            <th>Cheques</th>
                            <th>Tarjeta Crédito</th>
                            <th>Crédito</th>
                            <th>NV</th>
                            <th>NC</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asignacion->cuadres as $cuadre)
                            <tr>
                                <td>
                                    @if($cuadre->IdTipoCuadre === 'A')
                                        <span class="badge badge-success">Apertura</span>
                                    @else
                                        <span class="badge badge-danger">Cierre</span>
                                    @endif
                                </td>
                                <td>{{ $cuadre->CuadreFecha ? \Carbon\Carbon::parse($cuadre->CuadreFecha)->format('d/m/Y H:i') : '—' }}</td>
                                <td class="data-num">${{ number_format($cuadre->CuadreValorEfectivo, 2) }}</td>
                                <td class="data-num">{{ $cuadre->CuadreCantidadCheques }} / ${{ number_format($cuadre->CuadreValorCheques, 2) }}</td>
                                <td class="data-num">{{ $cuadre->CuadreCantidadTC }} / ${{ number_format($cuadre->CuadreValorTC, 2) }}</td>
                                <td class="data-num">{{ $cuadre->CuadreCantidadCredito }} / ${{ number_format($cuadre->CuadreValorCredito, 2) }}</td>
                                <td class="data-num">{{ $cuadre->CuadreCantNV }} / ${{ number_format($cuadre->CuadreValorNV, 2) }}</td>
                                <td class="data-num">{{ $cuadre->CuadreCantNC }} / ${{ number_format($cuadre->CuadreValorNC, 2) }}</td>
                                <td class="data-num" style="font-weight:600">${{ number_format($cuadre->Total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-4" style="color:var(--text-muted)">
            No hay cuadres registrados para esta asignación
        </div>
    </div>
@endif
@endsection
