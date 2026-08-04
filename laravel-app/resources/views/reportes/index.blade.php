@extends('layouts.app')
@section('title', 'Reportes')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-chart-bar"></i> Reportes</h2>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('reportes.ventas_fecha') }}" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-info">
                    <div style="font-weight:600;font-size:.875rem;color:var(--ink)">Ventas por fecha</div>
                    <div class="stat-label">Consultar ventas en un rango de fechas</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('reportes.ventas_cliente') }}" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer">
                <div class="stat-icon green">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-info">
                    <div style="font-weight:600;font-size:.875rem;color:var(--ink)">Ventas por cliente</div>
                    <div class="stat-label">Historial de compras por cliente</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('reportes.productos_vendidos') }}" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer">
                <div class="stat-icon orange">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="stat-info">
                    <div style="font-weight:600;font-size:.875rem;color:var(--ink)">Productos más vendidos</div>
                    <div class="stat-label">Top productos por volumen de venta</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('reportes.inventario') }}" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer">
                <div class="stat-icon teal">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-info">
                    <div style="font-weight:600;font-size:.875rem;color:var(--ink)">Inventario actual</div>
                    <div class="stat-label">Stock por almacén y categoría</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-4">
        <a href="{{ route('reportes.estado_cuenta') }}" class="text-decoration-none">
            <div class="stat-card" style="cursor:pointer">
                <div class="stat-icon red">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-info">
                    <div style="font-weight:600;font-size:.875rem;color:var(--ink)">Estado de cuenta</div>
                    <div class="stat-label">Cuentas por cobrar de clientes</div>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
