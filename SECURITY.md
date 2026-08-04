# Seguridad — SDFEI

## Resumen

El sistema SDFEI implementa múltiples capas de seguridad tanto en el código legacy (PHP) como en la migración Laravel.

## Legacy (TIENDA/php/Security/)

### RateLimiter
- Bloquea usuario después de 5 intentos fallidos
- Tiempo de bloqueo: 15 minutos
- Almacena en `logs/rate_limit.json`

### SecurityLogger
- Registra intentos de login (exitosos y fallidos)
- Registra violaciones CSRF
- Registra intentos de SQL injection
- Almacena en `logs/security.log`

### SecurityHeaders
- Content-Security-Policy (CSP)
- X-Frame-Options: DENY
- X-Content-Type-Options: nosniff
- Strict-Transport-Security (HSTS)
- X-XSS-Protection: 1; mode=block
- Referrer-Policy: strict-origin-when-cross-origin
- Permissions-Policy: camera=(), microphone=()

### AuditTrail
- Registra INSERT, UPDATE, DELETE en la BD
- Almacena en `logs/audit.log`
- Incluye usuario, tabla, registro, datos anteriores/nuevos

## Laravel

### Autenticación
- Password hashing con bcrypt (password_hash/password_verify)
- Sesión segura con CSRF token
- Rate limiting nativo de Laravel

### Validación
- Validación de inputs en todos los controladores
- Form Request validation
- Protección CSRF automática

### Base de datos
- Eloquent ORM (previene SQL injection)
- Query builder con bindings parametrizados
- Transacciones para operaciones críticas

### Headers
- Middleware de seguridad
- CSP headers
- HSTS en producción

## Contraseñas

### Formato hash
```
$2y$10$... (bcrypt)
```

### Migración de contraseñas legacy
El script `MigrationFromLegacySeeder.php` hashea automáticamente las contraseñas en texto plano durante la migración.

```bash
php artisan db:seed --class=MigrationFromLegacySeeder
```

## Logs

### Ubicación
```
TIENDA/logs/
├── security.log     # Intentos de login, CSRF, SQLi
├── audit.log        # Cambios en BD (JSON por línea)
└── rate_limit.json  # Control de rate limiting
```

### Formato audit.log
```json
{
    "timestamp": "2024-01-01 12:00:00",
    "user": "admin",
    "action": "UPDATE",
    "table": "clientes",
    "record_id": "123",
    "old_data": {"Telefono": "123456"},
    "new_data": {"Telefono": "789012"},
    "ip": "192.168.1.1"
}
```

## Verificación

### Tests de seguridad
```bash
# Tests post-fix (deben pasar)
./vendor/bin/phpunit --testsuite Security

# Tests avanzados (Fase 2)
./vendor/bin/phpunit --filter AdvancedSecurityTest
```

### Verificación manual
1. Intentar login con contraseña incorrecta → bloqueo después de 5 intentos
2. Verificar logs en `TIENDA/logs/security.log`
3. Verificar headers con `curl -I http://localhost`
4. Verificar CSRF en formularios

## Pendiente

- [ ] WAF (Web Application Firewall)
- [ ] Rate limiting por IP en formularios
- [ ] Encriptación de datos sensibles en BD
- [ ] Rotación automática de logs
- [ ] Monitoreo de seguridad en tiempo real
