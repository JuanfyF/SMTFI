@extends('layouts.app')
@section('title', 'Ventas por Fecha')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-calendar-alt"></i> Ventas por Fecha</h2>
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
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-file-invoice"></i></div>
                <div class="stat-info">
                    <div class="stat-value">{{ number_format($totales['cantidad']) }}</div>
                    <div class="stat-label">Total facturas</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <div class="stat-value">${{ number_format($totales['ventas'], 2) }}</div>
                    <div class="stat-label">Total ventas</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4">
            <div class="stat-card">
                <div class="stat-icon teal"><i class="fas fa-percentage"></i></div>
                <div class="stat-info">
                    <div class="stat-value">${{ number_format($totales['iva'], 2) }}</div>
                    <div class="stat-label">Total IVA</div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cantidad Facturas</th>
                    <th>Total Ventas</th>
                    <th>Total IVA</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($venta->FechaMov)->format('d/m/Y') }}</td>
                        <td class="data-num">{{ $venta->cantidad }}</td>
                        <td class="data-num">${{ number_format($venta->total_ventas, 2) }}</td>
                        <td class="data-num">${{ number_format($venta->total_iva, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted)">No hay ventas en el rango seleccionado</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
