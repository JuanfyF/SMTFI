@extends('layouts.app')
@section('title', 'Notas de Venta')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-sticky-note"></i> Notas de Venta</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}" placeholder="Cliente o cédula...">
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
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Cédula/RUC</th>
                <th>Almacén</th>
                <th>Subtotal</th>
                <th>IVA</th>
                <th>Total</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($notas as $nota)
                <tr>
                    <td class="data-id">{{ $nota->IdNotaVenta }}</td>
                    <td>{{ \Carbon\Carbon::parse($nota->Fecha)->format('d/m/Y') }}</td>
                    <td>{{ $nota->cliente->Nombres ?? 'N/A' }} {{ $nota->cliente->Apellidos ?? '' }}</td>
                    <td class="data-id">{{ $nota->cliente->CedulaRUC ?? '—' }}</td>
                    <td>{{ $nota->almacen->DescripcionAlmacen ?? '—' }}</td>
                    <td class="data-num">${{ number_format($nota->Subtotal, 2) }}</td>
                    <td class="data-num">${{ number_format($nota->Iva, 2) }}</td>
                    <td class="data-num" style="font-weight:600">${{ number_format($nota->Total, 2) }}</td>
                    <td>
                        <a href="{{ route('notas-venta.show', $nota->IdNotaVenta) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron notas de venta
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $notas->withQueryString()->links() }}
@endsection
