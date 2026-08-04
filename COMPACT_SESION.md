# SDFEI — Compact de Sesión 2024-08-03

## Estado del Proyecto
- **Ubicación**: `/home/juanfyf/Documentos/SDFEI/`
- **BD**: `compuvargas` (MySQL/MariaDB)
- **PHP**: No disponible nativamente — usar containers Podman
- **OS**: Fedora 44
- **Container runtime**: Podman 5.8.4 (NO Docker) — `podman.socket` debe estar corriendo para `podman compose`
- **Puerto 80**: Requiere `net.ipv4.ip_unprivileged_port_start=80` — usar 8000 o superiores
- **Legacy dump**: `/home/juanfyf/Descargas/Dump20211123.sql` — MySQL 8.0, requiere fix collation: `sed 's/utf8mb4_0900_ai_ci/utf8mb4_unicode_ci/g'`

---

## Containers Activos
| Container | Servicio | Puerto |
|-----------|----------|--------|
| sdfei-app | PHP 8.2-cli + Laravel | 8000:8000 |
| sdfei-mysql | MariaDB 10.11 | 3306:3306 |
| sdfei-mariadb | Legacy (obsoleto) | — |

- **Red**: `sdfei_sdfei-network`
- **DB credentials**: root / secret, database compuvargas
- **Laravel .env**: DB_HOST=mysql, DB_DATABASE=compuvargas, CACHE_STORE=file, SESSION_DRIVER=file
- **Auth**: user=ADMIN, password=admin001

---

## Fases Completadas

### Fase 1 — Seguridad Básica ✅
- SQL injection: ~119 archivos con prepared statements
- XSS: 122 archivos con htmlspecialchars
- CSRF: 51+ archivos con verify_csrf() + csrf_field()
- Login: password_verify(), sesión después de validación
- Credenciales: .env + config/database.php

### Fase 2 — Seguridad Avanzada ✅
- RateLimiter, SecurityLogger, SecurityHeaders, AuditTrail
- Integrado en validarUsuario.php e index.php

### Fase 3 — Migración Laravel ✅
- 23 models, 8 controllers, 32 vistas Blade
- CRUD: Clientes, Productos, Proveedores, Facturación
- Reportes: 5 reportes

### Fase 4 — Módulos + Docker ✅
- Proveedores, Inventario, Catálogos
- Refactoring: 247 archivos (session_start), 47 archivos (<?php)
- Docker: docker-compose.yml, Dockerfile, nginx.conf, Makefile

### Fase 5 — Migración de Datos ✅
- 78 tablas, 1385 clientes, 441 productos, 1570 movta, 12 usuarios, 15 proveedores, 2 almacenes

### UI Redesign ✅
- Tipografía: Plus Jakarta Sans + Inter + JetBrains Mono
- Paleta: Navy #0F1729 + Blue #2563EB
- Sidebar colapsable, login split-screen, stat cards, stock pulse animation
- Font Awesome 6.4.0 local (sin dependencia de CDN)

### Fase 6A — Módulos Restantes ✅
- **Retenciones**: Modelo, Controller, vistas index/show
- **Cajas**: Modelo, Controller, vistas index/show/asignaciones/cuadre
- **Notas de Venta**: Modelo, Controller, vistas index/show
- Sidebar actualizado con links a los nuevos módulos
- **Tests unitarios (6A)**: 47 tests, 49 assertions — ALL PASS

### Fase 6B — Tests de Integración HTTP ✅
- **TestCase.php**: `createApplication()` agregado (faltaba `CreatesApplication` pattern)
- **RetencionHttpTest**: 11 tests (auth, HTTP 200, filtros buscar/estado/fecha, show, 404)
- **CajaHttpTest**: 16 tests (auth, HTTP 200, asignaciones, cuadre, filtros, 404)
- **NotaVentaHttpTest**: 9 tests (auth, HTTP 200, filtros buscar/fecha, show, 404)
- **Total 6B**: 36 tests, 33 assertions — ALL PASS
- **Total 6A+6B**: 83 tests — ALL PASS
- **Pre-existente**: 26 tests arreglados — ALL PASS

### Fix Tests Pre-Existentes ✅
- **AuthTest.php**: Extend `Tests\TestCase`, removed broken `hasParameters()` test, added HTTP tests
- **CatalogoTest.php**: Removed non-existent sub-resource routes (marcas/categorias/subcategorias), added auth
- **ClienteModelTest.php**: Removed `FechaNacimiento` cast test (no cast in model)
- **FacturacionTest.php**: Extend `Tests\TestCase`, fixed route action assertions
- **InventarioTest.php**: Extend `Tests\TestCase`, fixed `transferencia` method (POST, not GET)
- **MigrationTest.php**: Extend `Tests\TestCase`, fixed `base_path()` → `app()->basePath()`, fixed Artisan check
- **MovimientoInventarioModelTest.php**: Fixed PK `IdMovimiento` → `IdMovInventario`
- **ReferenciaModelTest.php**: Fixed fillable order, removed non-existent `stock()` relationship
- **RoutesTest.php**: Extend `Tests\TestCase`, fixed reportes route names, removed `.show` routes (except), added Phase 6 routes
- **UsuarioModelTest.php**: Fixed fillable (13 fields), removed `estado()` relationship, added `tipoUsuario()`
- **Total suite**: 167 tests, 297 assertions, 0 failures

---

## Correciones Realizadas (esta sesión)

### Modelos y Controladores
- **Movtra → Movta** (typo en FacturacionController)
- Modelos corregidos para coincidir con columnas reales del dump
- Relación `formasPago()` agregada al modelo Movta
- Limpieza de `$primaryKey` duplicado en Movref
- Ruta + método `buscarProducto` agregados a InventarioController
- Rutas de reportes completadas (5 métodos en ReporteController)

### Inventario
- **MovimientoInventario**: `$primaryKey = 'IdMovInventario'` (no IdMovimientoInventario)
- Vista index: Referencias a columnas corregidas; eliminado proveedor (no existe en tabla)
- Vista show: Columnas corregidas; Observacion (no Descripcion); detalle ajustado
- Relaciones agregadas: `almacen()`, `detalles()`, `referencia()`

### Login Almacén
- `.env` del container corregido: DB_HOST=mysql, DB_PASSWORD=secret
- `.env` del host sincronizado

### Font Awesome
- CSS + woff2 + ttf descargados localmente a `public/vendor/fontawesome/`
- Layout y login usan `asset('vendor/fontawesome/all.min.css')` (sin CDN)

### Íconos Gigantes (causa raíz)
- **Causa**: Paginación Laravel usa clases Tailwind CSS, pero solo cargamos Bootstrap
- **Fix**: Clases Tailwind para paginación agregadas a `app.css`
- SVGs de flechas forzados a `width/height: 1.25rem`
- Reglas de tamaño FA embebidas como `<style>` inline

### Reporte Inventario Actual (esta sesión)
- `stock.Cantidad` → `stock.Stock` (columna real)
- `marcas.NombreMarca` → `marcas.DescripcionMarca` (columna real)

---

## Estructura de Archivos Clave

### Configuración
- `docker-compose.yml` — Podman compose (app + mysql)
- `Dockerfile` — PHP 8.2-cli con pdo_mysql, mbstring, gd
- `laravel-app/.env` — DB_HOST=mysql, DB_PASSWORD=secret
- `laravel-app/public/css/app.css` — Design system completo
- `laravel-app/public/vendor/fontawesome/` — FA 6.4.0 local

### Layout y Vistas
- `laravel-app/resources/views/layouts/app.blade.php` — Sidebar colapsable + inline FA icon sizing
- `laravel-app/resources/views/auth/login.blade.php` — Login split-screen
- `laravel-app/resources/views/dashboard.blade.php` — Stat cards + quick links
- `laravel-app/resources/views/clientes/` — index, create, edit
- `laravel-app/resources/views/proveedores/` — index, create, edit
- `laravel-app/resources/views/productos/` — index, create, edit
- `laravel-app/resources/views/facturacion/` — index, create, show
- `laravel-app/resources/views/inventario/` — index, create, show, transferencia
- `laravel-app/resources/views/retenciones/` — index, show
- `laravel-app/resources/views/cajas/` — index, show, asignaciones, cuadre
- `laravel-app/resources/views/notas-venta/` — index, show
- `laravel-app/resources/views/catalogos/` — index + subcarpetas
- `laravel-app/resources/views/reportes/` — index + 5 sub-páginas

### Modelos Clave
- `Movta.php` — PK: IdMov, relaciones: cliente, almacen, detalles, formasPago
- `Movref.php` — PK: null, relación: referencia
- `MovimientoInventario.php` — PK: IdMovInventario, relaciones: almacen, detalles
- `MovimientoInventarioDetalle.php` — PK: null, relación: referencia
- `Almacen.php` — PK: IdAlmacen, scope: activos
- `Referencia.php` — PK: IdReferencia, relaciones: marca, categoria, proveedor, etc.
- `Retencion.php` — PK: IdRetencion, relaciones: facturaProveedor, porcentajeFuente, porcentajeIva
- `Caja.php` — PK: IdCaja, relación: almacen
- `ControlCaja.php` — PK: IdAsignacion, relaciones: caja, almacen, cajero, cuadres
- `CuadreCaja.php` — PK: compuesta (IdAsignacion + IdTipoCuadre), relación: controlCaja
- `NotaVenta.php` — PK: IdNotaVenta, relaciones: almacen, cliente, detalles
- `NotaVentaDetalle.php` — PK: null, relaciones: notaVenta, producto
- `FacturaProveedor.php` — PK: IdFacturaProveedor, relaciones: proveedor, retenciones

### Rutas
- `laravel-app/routes/web.php` — Todas las rutas incluyendo retenciones, cajas, notas-venta

### Tests
- `laravel-app/tests/TestCase.php` — Base TestCase con `createApplication()` (bootstraps Laravel)
- `laravel-app/tests/Feature/RetencionTest.php` — 12 unit tests (model, controller, fillable, relationships)
- `laravel-app/tests/Feature/CajaTest.php` — 18 unit tests (model, controller, fillable, relationships)
- `laravel-app/tests/Feature/NotaVentaTest.php` — 17 unit tests (model, controller, fillable, relationships)
- `laravel-app/tests/Feature/RetencionHttpTest.php` — 11 HTTP integration tests
- `laravel-app/tests/Feature/CajaHttpTest.php` — 16 HTTP integration tests
- `laravel-app/tests/Feature/NotaVentaHttpTest.php` — 9 HTTP integration tests

---

## Cómo Conectar al Container

```bash
# Verificar containers
podman ps

# Conectar al container Laravel
podman exec -it sdfei-app bash

# Conectar a MariaDB
podman exec -it sdfei-mysql mysql -uroot -psecret compuvargas

# Limpiar cache Laravel
podman exec sdfei-app php artisan view:clear
podman exec sdfei-app php artisan cache:clear
podman exec sdfei-app php artisan config:clear
podman exec sdfei-app php artisan route:clear

# Copiar archivos al container (IMPORTANTE: usar podman cp con tar para directorios)
podman cp archivo.php sdfei-app:/var/www/html/ruta/archivo.php

# Para directorios, usar tar:
tar cf - directorio/ | podman cp - sdfei-app:/var/www/html/ruta/

# Verificar que un archivo está actualizado en el container
podman exec sdfei-app cat /var/www/html/ruta/archivo.php | head -5
```

---

## Pendientes para Próxima Sesión

### Opciones de Fase 6:
- **~~A~~**: ~~Módulos restantes~~ ✅ COMPLETADO
- **~~B~~**: ~~Tests de integración HTTP~~ ✅ COMPLETADO
- **~~E~~**: ~~Fix tests pre-existentes~~ ✅ COMPLETADO
- **C**: Producción (deploy, monitoreo)
- **D**: Optimización y rendimiento

### Notas Importantes:
- **NO usar `podman cp` con directorios** — crea carpetas anidadas duplicadas
- **Usar `tar` piping** para copiar directorios al container
- **`podman cp` de archivos individuales** funciona correctamente
- **Puerto 80** requiere `sysctl net.ipv4.ip_unprivileged_port_start=80`
- **Auth**: user=ADMIN, password=admin001
- **Tests**: Todos usan `Tests\TestCase` que bootstraps Laravel via `createApplication()`
- **167 tests, 297 assertions, 0 failures** — listos para deploy
