# SDFEI — Laravel Application

Aplicación Laravel 10 del Sistema de Facturación e Inventario SDFEI.

## Inicio rápido

```bash
# La app ya está corriendo en http://localhost:8000
# Credenciales: ADMIN / admin001

# Si necesitas reiniciar los contenedores:
podman compose up -d
```

## Estructura

- `app/Http/Controllers/` — 14 controladores
- `app/Models/` — 32 modelos Eloquent
- `resources/views/` — 40+ vistas Blade
- `routes/web.php` — Todas las rutas
- `tests/` — 167 tests (PHPUnit 10.5)

## Tests

```bash
podman exec sdfei-app php /var/www/html/vendor/bin/phpunit --testdox
```

## Seguridad

- CSRF, XSS, SQL injection protections
- Rate limiting en login
- Session encryption
- Soft deletes para preservar datos
