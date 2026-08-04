@extends('layouts.app')
@section('title', 'Factura #' . $factura->IdMov)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="fas fa-file-invoice-dollar"></i> Factura #{{ $factura->IdMov }}</h2>
    <a href="{{ route('facturacion.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <strong>Fecha:</strong> {{ \Carbon\Carbon::parse($factura->Fecha)->format('d/m/Y') }}
    </div>
    <div class="col-md-3">
        <strong>SRI:</strong> {{ $factura->FactSri ?? 'N/A' }}
    </div>
    <div class="col-md-3">
        <strong>Estado:</strong>
        @if($factura->Estado === 'A')
            <span class="badge bg-success">Activo</span>
        @else
            <span class="badge bg-secondary">{{ $factura->Estado }}</span>
        @endif
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Cliente</h6></div>
            <div class="card-body">
                <p class="mb-1"><strong>Nombre:</strong> {{ $factura->cliente->Apellidos ?? '' }} {{ $factura->cliente->Nombres ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Cédula/RUC:</strong> {{ $factura->cliente->CedulaRUC ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Dirección:</strong> {{ $factura->cliente->Direccion ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header"><h6 class="mb-0">Almacén</h6></div>
            <div class="card-body">
                <p class="mb-1"><strong>Almacén:</strong> {{ $factura->almacen->DescripcionAlmacen ?? 'N/A' }}</p>
                <p class="mb-1"><strong>Usuario:</strong> {{ $factura->aud_usuario_proc ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Productos</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unit.</th>
                        <th>Descuento</th>
                        <th>Subtotal</th>
                        <th>IVA</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($factura->detalles as $det)
                        <tr>
                            <td>{{ $det->Item }}</td>
                            <td>{{ $det->referencia->DescripcionReferencia ?? 'N/A' }}</td>
                            <td>{{ number_format($det->Cantidad, 2) }}</td>
                            <td>${{ number_format($det->Precio, 4) }}</td>
                            <td>${{ number_format($det->Descuento, 2) }}</td>
                            <td>${{ number_format($det->SubTotalLinea, 2) }}</td>
                            <td>${{ number_format($det->ValorImpto, 2) }}</td>
                            <td><strong>${{ number_format($det->TotalLinea, 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center">No hay detalles</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        <div class="row text-end">
            <div class="col-md-8"><strong>Subtotal:</strong></div>
            <div class="col-md-4">${{ number_format($factura->SubTotal, 2) }}</div>
        </div>
        <div class="row text-end">
            <div class="col-md-8"><strong>IVA:</strong></div>
            <div class="col-md-4">${{ number_format($factura->Impuesto, 2) }}</div>
        </div>
        <div class="row text-end">
            <div class="col-md-8"><strong>Descuento:</strong></div>
            <div class="col-md-4">${{ number_format($factura->Descuento, 2) }}</div>
        </div>
        <div class="row text-end">
            <div class="col-md-8"><h5 class="mb-0"><strong>TOTAL:</strong></h5></div>
            <div class="col-md-4"><h5 class="mb-0"><strong>${{ number_format($factura->Total, 2) }}</strong></h5></div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><h5 class="mb-0">Formas de Pago</h5></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Forma de Pago</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($factura->formasPago as $fp)
                        <tr>
                            <td>{{ $fp->IdFormaPago }}</td>
                            <td>${{ number_format($fp->Valor, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center">No hay formas de pago registradas</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
