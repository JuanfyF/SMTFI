@extends('layouts.app')
@section('title', 'Facturación')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-file-invoice-dollar"></i> Facturación</h2>
    <a href="{{ route('facturacion.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Nueva factura
    </a>
</div>

<div class="d-flex gap-2 mb-3 flex-wrap">
    <div class="search-bar">
        <form method="GET">
            <div class="input-group">
                <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Buscar por cliente o cédula...">
                <input type="date" class="form-control" name="fecha" value="{{ request('fecha') }}" style="max-width:160px">
                <button class="btn" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Cédula</th>
                <th>Almacén</th>
                <th>Subtotal</th>
                <th>IVA</th>
                <th>Total</th>
                <th>Estado</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($facturas as $factura)
                <tr>
                    <td class="data-id">{{ $factura->IdMov }}</td>
                    <td>{{ \Carbon\Carbon::parse($factura->Fecha)->format('d/m/Y') }}</td>
                    <td>{{ $factura->cliente->Nombres ?? 'N/A' }} {{ $factura->cliente->Apellidos ?? '' }}</td>
                    <td class="data-id">{{ $factura->cliente->CedulaRUC ?? '—' }}</td>
                    <td>{{ $factura->almacen->DescripcionAlmacen ?? '—' }}</td>
                    <td class="data-num">${{ number_format($factura->SubTotal, 2) }}</td>
                    <td class="data-num">${{ number_format($factura->Impuesto, 2) }}</td>
                    <td class="data-num" style="font-weight:600">${{ number_format($factura->Total, 2) }}</td>
                    <td>
                        @if($factura->Estado === 'A')
                            <span class="badge badge-success">Activa</span>
                        @elseif($factura->Estado === 'X')
                            <span class="badge badge-danger">Anulada</span>
                        @else
                            <span class="badge" style="background:var(--paper);color:var(--text-muted)">{{ $factura->Estado }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('facturacion.show', $factura->IdMov) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron facturas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $facturas->withQueryString()->links() }}
@endsection
