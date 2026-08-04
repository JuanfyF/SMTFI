# SMTFI — Sistema Monolítico Transaccional de Facturación e Inventario

Sistema completo de facturación, inventario y gestión comercial para la empresa CompuVargas. Migrado desde PHP legacy a Laravel 10 con contenedores Podman, tests automatizados y seguridad aplicada.

> **Proyecto personal de portafolio.** Este sistema fue desarrollado como proyecto de práctica y aprendizaje para demostrar habilidades de desarrollo full-stack con PHP. No representa un producto comercial activo ni está afiliado a ninguna empresa.

**Periodo de desarrollo:** abril - junio de 2023 
**Actualizado:** agosto de 2026

---

## Capturas del Sistema

| Login | Dashboard |
|-------|-----------|
| ![Login](docs/login.png) | ![Dashboard](docs/dashboard.png) |

| Facturación | Inventario |
|-------------|------------|
| ![Facturación](docs/facturacion.png) | ![Inventario](docs/inventario.png) |

---

## Módulos

| Módulo | Descripción | Estado |
|--------|-------------|--------|
| **Dashboard** | Resumen con estadísticas de clientes, productos, ventas y usuarios | ✅ |
| **Clientes** | CRUD completo con búsqueda por cédula, nombre y apellido | ✅ |
| **Proveedores** | CRUD con gestión de estado activo/inactivo | ✅ |
| **Productos** | CRUD con categorías, marcas, subcategorías y control de stock | ✅ |
| **Facturación** | Creación de facturas con cálculo automático de IVA, detalle de líneas y formas de pago | ✅ |
| **Inventario** | Registro de movimientos de entrada, salida y transferencias entre almacenes | ✅ |
| **Retenciones** | Consulta de retenciones con filtros por fecha, estado y número de factura | ✅ |
| **Cajas** | Control de cajas por almacén, asignaciones a cajeros y cuadre de caja | ✅ |
| **Notas de Venta** | Consulta de notas de venta con detalle de productos | ✅ |
| **Catálogos** | Consulta de marcas, categorías y subcategorías | ✅ |
| **Reportes** | 5 reportes: ventas por fecha, ventas por cliente, productos más vendidos, inventario actual, estado de cuenta | ✅ |

---

## Tech Stack

| Capa | Tecnología |
|------|------------|
| Backend | Laravel 10.50, PHP 8.2 |
| Frontend | Blade Templates, Bootstrap 5, Font Awesome 6.4 |
| Base de datos | MariaDB 10.11 |
| Containers | Podman 5.8.4 (compatible con Docker Compose) |
| Testing | PHPUnit 10.5 |
| Seguridad | CSRF, rate limiting, XSS protection, session encryption |

---

## Arquitectura

```
SDFEI/
├── laravel-app/                  # Aplicación Laravel 10
│   ├── app/
│   │   ├── Http/Controllers/     # 14 controladores
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ClienteController.php
│   │   │   ├── ProveedorController.php
│   │   │   ├── ProductoController.php
│   │   │   ├── FacturacionController.php
│   │   │   ├── InventarioController.php
│   │   │   ├── RetencionController.php
│   │   │   ├── CajaController.php
│   │   │   ├── NotaVentaController.php
│   │   │   ├── CatalogoController.php
│   │   │   └── ReporteController.php
│   │   └── Models/               # 32 modelos Eloquent
│   ├── resources/views/          # 40+ vistas Blade
│   │   ├── layouts/app.blade.php
│   │   ├── auth/login.blade.php
│   │   ├── dashboard.blade.php
│   │   ├── clientes/
│   │   ├── proveedores/
│   │   ├── productos/
│   │   ├── facturacion/
│   │   ├── inventario/
│   │   ├── retenciones/
│   │   ├── cajas/
│   │   ├── notas-venta/
│   │   ├── catalogos/
│   │   └── reportes/
│   ├── routes/web.php            # Todas las rutas
│   ├── tests/                    # 167 tests
│   │   ├── Feature/              # Tests HTTP + rutas
│   │   └── Unit/Models/          # Tests de modelos
│   ├── public/css/app.css        # Design system
│   └── public/vendor/fontawesome/ # Font Awesome local
├── docker-compose.yml            # Podman/Docker Compose
├── Dockerfile                    # PHP 8.2 CLI
├── COMPACT_SESION.md             # Documentación del proyecto
└── README.md
```

---

## Instalación

### Requisitos

- PHP 8.2+
- MariaDB 10.11+ o MySQL 8.0+
- Podman 5.8+ (o Docker)
- Git

### Con Podman/Docker (Recomendado)

```bash
# Clonar repositorio
git clone https://github.com/JuanfyF/SMTFI
cd SDFEI

# Levantar contenedores
podman compose up -d

# La app estará disponible en http://localhost:8000
```

### Credenciales de acceso

| Campo | Valor |
|-------|-------|
| Usuario | `ADMIN` |
| Contraseña | `admin001` |
| Almacén | Seleccionar cualquiera de la lista |

### Base de datos

El sistema usa la base de datos que contiene:

- **1,385 clientes** registrados
- **441 productos** con categorías y marcas
- **1,570 movimientos** de venta
- **15 proveedores** activos
- **12 usuarios** del sistema
- **2 almacenes** configurados

---

## Seguridad

| Medida | Implementación |
|--------|----------------|
| **CSRF Protection** | Middleware `VerifyCsrfToken` + `@csrf` en todos los formularios |
| **SQL Injection** | Eloquent ORM con binding paramétrico en todas las queries |
| **XSS Protection** | Blade `{{ }}` escaping + `escapeHtml()` en JavaScript |
| **Rate Limiting** | `throttle:5,1` en login (5 intentos por minuto) |
| **Session Encryption** | `SESSION_ENCRYPT=true` |
| **Password Hashing** | `password_verify()` con hashes bcrypt |
| **Debug Mode** | `APP_DEBUG=false` en producción |
| **Soft Deletes** | Borrado lógico con `Estado = 'X'` (preserva datos) |
| **Audit Trail** | Campos `aud_usuario_proc` y `aud_fecha_proc` en tablas principales |

---

## Testing

```bash
# Ejecutar todos los tests (167 tests, 297 assertions)
podman exec sdfei-app php /var/www/html/vendor/bin/phpunit

# Ver resultado detallado
podman exec sdfei-app php /var/www/html/vendor/bin/phpunit --testdox
```

### Cobertura de tests

| Tipo | Tests | Cobertura |
|------|-------|-----------|
| **Unit - Modelos** | 42 | Table name, PK, fillable, relationships |
| **Feature - Rutas** | 10 | Existencia de rutas por módulo |
| **Feature - HTTP** | 37 | Auth guard, HTTP 200, filtros, 404 |
| **Feature - Controllers** | 18 | Métodos existentes |
| **Feature - Auth** | 7 | Login, logout, validación |
| **Feature - Migration** | 5 | Seeders, migraciones, artisan |
| **Total** | **167** | **297 assertions** |

---

## Seguridad aplicada (Legacy → Laravel)

### Fase 1 — Seguridad Básica
- SQL Injection: ~119 archivos con prepared statements
- XSS: 122 archivos con htmlspecialchars
- CSRF: 51+ archivos con verify_csrf() + csrf_field()
- Login: password_verify(), sesión después de validación
- Credenciales: .env + config/database.php

### Fase 2 — Seguridad Avanzada
- RateLimiter, SecurityLogger, SecurityHeaders, AuditTrail
- Integrado en validarUsuario.php e index.php

### Fase 3 — Migración Laravel
- 32 models, 14 controllers, 40+ vistas Blade
- CRUD completo: Clientes, Productos, Proveedores, Facturación
- 5 reportes con consultas optimizadas

### Fase 4 — Módulos + Docker
- Proveedores, Inventario, Catálogos
- Refactoring: 247 archivos (session_start), 47 archivos (<?php)
- Docker: docker-compose.yml, Dockerfile, nginx.conf

### Fase 5 — Migración de Datos
- 78 tablas migradas desde sistema legacy
- 1,385 clientes, 441 productos, 1,570 movimientos

### Fase 6A — Módulos Restantes
- Retenciones, Cajas, Notas de Venta
- 47 tests unitarios

### Fase 6B — Tests de Integración HTTP
- Tests HTTP con autenticación
- Tests de filtros y paginación
- Tests de 404 y autorización

### Fase 6C — Seguridad Crítica
- SQL injection fixes (Eloquent en vez de DB::table)
- Rate limiting en login
- Session encryption
- XSS fix en JavaScript
- Password fuera de mass-assignment
- DB::transaction en facturas
- .gitignore completo

---

## Diseño UI

| Elemento | Detalle |
|----------|---------|
| **Tipografía** | Plus Jakarta Sans (headings) + Inter (cuerpo) + JetBrains Mono (código) |
| **Paleta** | Navy `#0F1729` + Blue `#2563EB` + White |
| **Sidebar** | Colapsable con iconos Font Awesome 6.4 (local, sin CDN) |
| **Login** | Split-screen con panel visual derecho |
| **Dashboard** | Stat cards con animación de pulso de stock |
| **Tablas** | Hover, paginación, badges de estado |
| **Responsive** | Mobile-first con sidebar overlay |

---

## Comandos útiles

```bash
# Verificar contenedores
podman ps

# Conectar al container Laravel
podman exec -it sdfei-app bash

# Conectar a MariaDB
podman exec -it sdfei-mysql mysql -uroot -psecret compuvargas

# Limpiar cache
podman exec sdfei-app php artisan view:clear
podman exec sdfei-app php artisan cache:clear
podman exec sdfei-app php artisan config:clear
podman exec sdfei-app php artisan route:clear

# Copiar archivos al container
podman cp archivo.php sdfei-app:/var/www/html/ruta/archivo.php
```

---

## Autor

Desarrollado como proyecto de portafolio — Migración de sistema legacy PHP a Laravel 10.

---

## Licencia

Propietario — Uso interno
