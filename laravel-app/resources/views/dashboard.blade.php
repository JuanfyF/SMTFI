@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="page-header">
    <h2><i class="fas fa-th-large"></i> Dashboard</h2>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['clientes']) }}</div>
                <div class="stat-label">Clientes registrados</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="fas fa-cube"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['productos']) }}</div>
                <div class="stat-label">Productos en catálogo</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon teal">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['movimientos']) }}</div>
                <div class="stat-label">Movimientos de venta</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($stats['usuarios']) }}</div>
                <div class="stat-label">Usuarios del sistema</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-bolt me-1" style="color:var(--accent)"></i>
                Accesos rápidos
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('facturacion.create') }}" class="d-flex align-items-center gap-3 text-decoration-none p-2 rounded" style="color:var(--text);transition:background .15s" onmouseover="this.style.background='var(--accent-muted)'" onmouseout="this.style.background='transparent'">
                        <div class="stat-icon blue" style="width:36px;height:36px;font-size:.85rem">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.8125rem">Nueva factura</div>
                            <div style="font-size:.75rem;color:var(--text-muted)">Crear una venta rápida</div>
                        </div>
                    </a>
                    <a href="{{ route('inventario.create') }}" class="d-flex align-items-center gap-3 text-decoration-none p-2 rounded" style="color:var(--text);transition:background .15s" onmouseover="this.style.background='var(--accent-muted)'" onmouseout="this.style.background='transparent'">
                        <div class="stat-icon green" style="width:36px;height:36px;font-size:.85rem">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.8125rem">Registrar entrada</div>
                            <div style="font-size:.75rem;color:var(--text-muted)">Agregar productos al inventario</div>
                        </div>
                    </a>
                    <a href="{{ route('productos.index') }}" class="d-flex align-items-center gap-3 text-decoration-none p-2 rounded" style="color:var(--text);transition:background .15s" onmouseover="this.style.background='var(--accent-muted)'" onmouseout="this.style.background='transparent'">
                        <div class="stat-icon teal" style="width:36px;height:36px;font-size:.85rem">
                            <i class="fas fa-search"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.8125rem">Buscar productos</div>
                            <div style="font-size:.75rem;color:var(--text-muted)">Consultar catálogo y precios</div>
                        </div>
                    </a>
                    <a href="{{ route('reportes.index') }}" class="d-flex align-items-center gap-3 text-decoration-none p-2 rounded" style="color:var(--text);transition:background .15s" onmouseover="this.style.background='var(--accent-muted)'" onmouseout="this.style.background='transparent'">
                        <div class="stat-icon orange" style="width:36px;height:36px;font-size:.85rem">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:.8125rem">Ver reportes</div>
                            <div style="font-size:.75rem;color:var(--text-muted)">Ventas, inventario y más</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle me-1" style="color:var(--text-muted)"></i>
                Información del sistema
            </div>
            <div class="card-body">
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-center pb-2" style="border-bottom:1px solid var(--border)">
                        <span style="font-size:.8125rem;color:var(--text-muted)">Versión</span>
                        <span class="badge badge-primary">1.0.0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-2" style="border-bottom:1px solid var(--border)">
                        <span style="font-size:.8125rem;color:var(--text-muted)">Base de datos</span>
                        <span class="badge badge-success">Conectada</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pb-2" style="border-bottom:1px solid var(--border)">
                        <span style="font-size:.8125rem;color:var(--text-muted)">Almacén activo</span>
                        <span style="font-weight:600;font-size:.8125rem">{{ session('almacen_nombre', 'A LABAHIA') }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:.8125rem;color:var(--text-muted)">Usuario</span>
                        <span style="font-weight:600;font-size:.8125rem">{{ session('login_user', '—') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
