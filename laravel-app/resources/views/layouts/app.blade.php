<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SDFEI')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/all.min.css') }}">
    <style>
      i.fas,i.far,i.fab,i.fa-solid,i.fa-regular,i.fa-brands,[class^="fa-"],[class*=" fa-"]{font-size:.875rem!important;line-height:1;vertical-align:middle}
      .page-header h2 i{font-size:1.25rem!important}
      .page-header .btn i{font-size:.85rem!important}
      .stat-icon i{font-size:1rem!important}
      .btn i{font-size:.85rem!important}
      .btn-sm i{font-size:.75rem!important}
      .sidebar-link i{font-size:1.05rem!important}
      .sidebar-toggle i{font-size:1rem!important}
      .table i{font-size:.8rem!important}
      .card-header i{font-size:.85rem!important}
      .alert i{font-size:.85rem!important}
    </style>
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

    <nav class="sidebar" id="sidebar">
        <div class="sidebar-logo">SDFEI</div>
        <div class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('clientes.index') }}" class="sidebar-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="{{ route('proveedores.index') }}" class="sidebar-link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}">
                <i class="fas fa-truck"></i>
                <span>Proveedores</span>
            </a>
            <a href="{{ route('productos.index') }}" class="sidebar-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                <i class="fas fa-cube"></i>
                <span>Productos</span>
            </a>
            <a href="{{ route('facturacion.index') }}" class="sidebar-link {{ request()->routeIs('facturacion.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Facturación</span>
            </a>
            <a href="{{ route('inventario.index') }}" class="sidebar-link {{ request()->routeIs('inventario.*') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i>
                <span>Inventario</span>
            </a>
            <a href="{{ route('retenciones.index') }}" class="sidebar-link {{ request()->routeIs('retenciones.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i>
                <span>Retenciones</span>
            </a>
            <a href="{{ route('cajas.index') }}" class="sidebar-link {{ request()->routeIs('cajas.*') ? 'active' : '' }}">
                <i class="fas fa-cash-register"></i>
                <span>Cajas</span>
            </a>
            <a href="{{ route('notas-venta.index') }}" class="sidebar-link {{ request()->routeIs('notas-venta.*') ? 'active' : '' }}">
                <i class="fas fa-sticky-note"></i>
                <span>N. Venta</span>
            </a>
            <a href="{{ route('catalogos.index') }}" class="sidebar-link {{ request()->routeIs('catalogos.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i>
                <span>Catálogos</span>
            </a>
            <a href="{{ route('reportes.index') }}" class="sidebar-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </a>
        </div>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-link" style="width:100%;border:none;background:none;cursor:pointer;font-family:inherit;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Salir</span>
                </button>
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="content-header">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
        </div>
        <div class="content-body">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.querySelector('.sidebar-overlay').classList.toggle('active');
        }
    </script>
    @stack('scripts')
</body>
</html>
