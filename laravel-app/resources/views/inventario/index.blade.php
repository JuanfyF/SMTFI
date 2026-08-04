@extends('layouts.app')
@section('title', 'Inventario')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-warehouse"></i> Inventario</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('inventario.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva entrada
        </a>
        <a href="{{ route('inventario.transferencia') }}" class="btn btn-outline-primary">
            <i class="fas fa-exchange-alt"></i> Transferencia
        </a>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Tipo</th>
                <th>Fecha</th>
                <th>Almacén</th>
                <th>Observación</th>
                <th>Estado</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($movimientos as $mov)
                <tr>
                    <td class="data-id">{{ $mov->IdMovInventario }}</td>
                    <td>
                        @if($mov->IdCodigoTraslado === 'E')
                            <span class="badge badge-success">Entrada</span>
                        @else
                            <span class="badge badge-info">Salida</span>
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($mov->FechaMovimiento)->format('d/m/Y') }}</td>
                    <td>{{ $mov->almacen->DescripcionAlmacen ?? '—' }}</td>
                    <td>{{ $mov->Observacion ?? '—' }}</td>
                    <td>
                        @if($mov->EstadoMovimiento === 'A')
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Anulado</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('inventario.show', $mov->IdMovInventario) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                        No hay movimientos de inventario registrados
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $movimientos->links() }}
@endsection
