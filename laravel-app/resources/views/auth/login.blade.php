<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión — SDFEI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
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
    <div class="login-wrapper">
        <div class="login-brand">
            <h1>SDF<span>EI</span></h1>
            <p>Sistema de Distribución y Facturación Electrónica</p>
        </div>
        <div class="login-form-side">
            <div class="login-form-card">
                <h2>Bienvenido</h2>
                <p class="subtitle">Ingresá tus credenciales para continuar</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input type="text" class="form-control" id="usuario" name="usuario"
                               value="{{ old('usuario') }}" required autofocus
                               placeholder="Tu nombre de usuario">
                    </div>
                    <div class="mb-3">
                        <label for="inputPassword" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="inputPassword"
                               name="inputPassword" required
                               placeholder="••••••••">
                    </div>
                    <div class="mb-4">
                        <label for="almacen" class="form-label">Almacén</label>
                        <select class="form-select" id="almacen" name="almacen" required>
                            <option value="">Seleccionar almacén</option>
                            @foreach($almacenes as $almacen)
                                <option value="{{ $almacen->IdAlmacen }}">
                                    {{ $almacen->DescripcionAlmacen }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Iniciar sesión
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
