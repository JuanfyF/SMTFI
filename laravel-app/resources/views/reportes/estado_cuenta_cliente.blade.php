@extends('layouts.app')
@section('title', 'Estado de Cuenta')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-money-bill-wave"></i> Estado de Cuenta</h2>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Cliente *</label>
                    <select class="form-select" name="IdCliente" required>
                        <option value="">Seleccionar cliente</option>
                        @foreach(\App\Models\Cliente::where('Estado', 'A')->orderBy('Apellidos')->get() as $cli)
                            <option value="{{ $cli->IdCliente }}" {{ request('IdCliente') == $cli->IdCliente ? 'selected' : '' }}>
                                {{ $cli->Apellidos }} {{ $cli->Nombres }} — {{ $cli->CedulaRUC }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fas fa-search"></i> Consultar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@if(isset($cliente))
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-user me-1"></i> Datos del Cliente</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><span class="form-label d-block">Nombre</span><span style="font-weight:500">{{ $cliente->Apellidos }} {{ $cliente->Nombres }}</span></div>
                <div class="col-md-3"><span class="form-label d-block">Cédula/RUC</span><span class="data-id" style="font-size:.875rem">{{ $cliente->CedulaRUC }}</span></div>
                <div class="col-md-3"><span class="form-label d-block">Dirección</span><span>{{ $cliente->Direccion ?? '—' }}</span></div>
                <div class="col-md-3"><span class="form-label d-block">Teléfono</span><span>{{ $cliente->Telefono ?? '—' }}</span></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-info">
                    <div class="stat-value">${{ number_format($totalPendiente, 2) }}</div>
                    <div class="stat-label">Pendiente de pago</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-file-invoice"></i></div>
                <div class="stat-info">
                    <div class="stat-value">{{ $cuentas->count() }}</div>
                    <div class="stat-label">Cuentas pendientes</div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th># Factura</th>
                    <th>Fecha</th>
                    <th>Valor Factura</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cuentas as $cta)
                    <tr>
                        <td class="data-id">{{ $cta->IdMov }}</td>
                        <td>{{ \Carbon\Carbon::parse($cta->FechaMov)->format('d/m/Y') }}</td>
                        <td class="data-num" style="font-weight:600">${{ number_format($cta->ValorFactura, 2) }}</td>
                        <td>
                            @if($cta->Estado === 'P')
                                <span class="badge badge-warning">Pendiente</span>
                            @else
                                <span class="badge badge-success">Pagado</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center py-4" style="color:var(--text-muted)">El cliente no tiene cuentas pendientes</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
