@extends('layouts.app')
@section('title', 'Ventas por Cliente')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-users"></i> Ventas por Cliente</h2>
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

@if(isset($ventas))
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Cédula/RUC</th>
                    <th>Facturas</th>
                    <th>Total Ventas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $i => $venta)
                    <tr>
                        <td class="data-id">{{ $i + 1 }}</td>
                        <td>{{ $venta->cliente->Apellidos ?? '' }} {{ $venta->cliente->Nombres ?? 'N/A' }}</td>
                        <td class="data-id">{{ $venta->cliente->CedulaRUC ?? 'N/A' }}</td>
                        <td class="data-num">{{ $venta->cantidad }}</td>
                        <td class="data-num" style="font-weight:600">${{ number_format($venta->total_ventas, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted)">No hay ventas en el rango seleccionado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
