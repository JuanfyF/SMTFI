@extends('layouts.app')
@section('title', 'Caja — ' . $caja->DescripcionCaja)
@section('content')
<div class="page-header">
    <h2><i class="fas fa-eye"></i> {{ $caja->DescripcionCaja }}</h2>
    <a href="{{ route('cajas.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <span class="form-label d-block">Almacén</span>
        <span style="font-weight:500">{{ $caja->almacen->DescripcionAlmacen ?? 'N/A' }}</span>
    </div>
    <div class="col-md-4">
        <span class="form-label d-block">Estado</span>
        @if($caja->EstadoCaja === 'A')
            <span class="badge badge-success">Activa</span>
        @else
            <span class="badge badge-danger">Inactiva</span>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="fas fa-list me-1"></i> Asignaciones</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Fecha</th>
                        <th>Cajero</th>
                        <th>Turno</th>
                        <th>Base</th>
                        <th>Estado</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($asignaciones as $asig)
                        <tr>
                            <td class="data-id">{{ $asig->IdAsignacion }}</td>
                            <td>{{ \Carbon\Carbon::parse($asig->FechaAsignacion)->format('d/m/Y') }}</td>
                            <td>{{ $asig->cajero->NombresUsuario ?? '—' }}</td>
                            <td>{{ $asig->IdTurno }}</td>
                            <td class="data-num">${{ number_format($asig->Base, 2) }}</td>
                            <td>
                                @if($asig->EstadoAsignacion === 'A')
                                    <span class="badge badge-success">Activa</span>
                                @else
                                    <span class="badge badge-danger">Cerrada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('cajas.cuadre', $asig->IdAsignacion) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4" style="color:var(--text-muted)">
                                No hay asignaciones para esta caja
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{ $asignaciones->links() }}
@endsection
