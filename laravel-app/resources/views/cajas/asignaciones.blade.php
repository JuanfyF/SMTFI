@extends('layouts.app')
@section('title', 'Asignaciones de Caja')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-exchange-alt"></i> Asignaciones de Caja</h2>
    <a href="{{ route('cajas.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Buscar</label>
                    <input type="text" class="form-control" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre de caja...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <select class="form-select" name="estado">
                        <option value="">Todos</option>
                        <option value="A" {{ request('estado') === 'A' ? 'selected' : '' }}>Activa</option>
                        <option value="C" {{ request('estado') === 'C' ? 'selected' : '' }}>Cerrada</option>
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
                <th>Caja</th>
                <th>Almacén</th>
                <th>Cajero</th>
                <th>Fecha</th>
                <th>Base</th>
                <th>Estado</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($asignaciones as $asig)
                <tr>
                    <td class="data-id">{{ $asig->IdAsignacion }}</td>
                    <td>{{ $asig->caja->DescripcionCaja ?? '—' }}</td>
                    <td>{{ $asig->almacen->DescripcionAlmacen ?? '—' }}</td>
                    <td>{{ $asig->cajero->NombresUsuario ?? '—' }}</td>
                    <td>{{ \Carbon\Carbon::parse($asig->FechaAsignacion)->format('d/m/Y') }}</td>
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
                    <td colspan="8" class="text-center py-4" style="color:var(--text-muted)">
                        No se encontraron asignaciones
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $asignaciones->withQueryString()->links() }}
@endsection
