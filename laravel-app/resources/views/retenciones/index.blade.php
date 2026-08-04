@extends('layouts.app')
@section('title', 'Retenciones')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-file-invoice"></i> Retenciones</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}" placeholder="Nº factura...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Fecha Inicio</label>
                    <input type="date" class="form-control" name="fecha_inicio" value="{{ request('fecha_inicio') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Fecha Fin</label>
                    <input type="date" class="form-control" name="fecha_fin" value="{{ request('fecha_fin') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="estado">
                        <option value="">Todos</option>
                        <option value="A" {{ request('estado') === 'A' ? 'selected' : '' }}>Activo</option>
                        <option value="X" {{ request('estado') === 'X' ? 'selected' : '' }}>Anulado</option>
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
                <th>#</th>
                <th>Nº Factura</th>
                <th>Proveedor</th>
                <th>Fecha</th>
                <th>Subtotal</th>
                <th>Ret. Fuente</th>
                <th>Ret. IVA</th>
                <th>Total</th>
                <th>Estado</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($retenciones as $ret)
                <tr>
                    <td class="data-id">{{ $ret->IdRetencion }}</td>
                    <td class="data-id">{{ $ret->NumeroCompletoFactura ?? '—' }}</td>
                    <td>{{ $ret->facturaProveedor->proveedor->DescripcionProveedor ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon::parse($ret->FechaRetencion)->format('d/m/Y') }}</td>
                    <td class="data-num">${{ number_format($ret->SubTotal, 2) }}</td>
                    <td class="data-num">${{ number_format($ret->ValorRetenidoFuente, 2) }}</td>
                    <td class="data-num">${{ number_format($ret->ValorRetenidoIva, 2) }}</td>
                    <td class="data-num" style="font-weight:600">${{ number_format($ret->Total, 2) }}</td>
                    <td>
                        @if($ret->Estado === 'A')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Anulado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('retenciones.show', $ret->IdRetencion) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron retenciones
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $retenciones->withQueryString()->links() }}
@endsection
