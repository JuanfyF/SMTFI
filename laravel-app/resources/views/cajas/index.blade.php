@extends('layouts.app')
@section('title', 'Cajas')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-cash-register"></i> Cajas</h2>
    <a href="{{ route('cajas.asignaciones') }}" class="btn btn-outline-primary">
        <i class="fas fa-exchange-alt"></i> Asignaciones
    </a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Descripción</th>
                <th>Almacén</th>
                <th>Estado</th>
                <th style="width:60px"></th>
            </tr>
        </thead>
        <tbody>
            @forelse($cajas as $caja)
                <tr>
                    <td class="data-id">{{ $caja->IdCaja }}</td>
                    <td>{{ $caja->DescripcionCaja }}</td>
                    <td>{{ $caja->almacen->DescripcionAlmacen ?? '—' }}</td>
                    <td>
                        @if($caja->EstadoCaja === 'A')
                            <span class="badge badge-success">Activa</span>
                        @else
                            <span class="badge badge-danger">Inactiva</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('cajas.show', $caja->IdCaja) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4" style="color:var(--text-muted)">
                        No hay cajas registradas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
