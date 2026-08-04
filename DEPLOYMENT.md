# Despliegue — SDFEI

## Requisitos del Servidor

| Componente | Mínimo | Recomendado |
|------------|--------|-------------|
| PHP | 8.1 | 8.2 |
| MySQL | 8.0 | 8.0+ |
| RAM | 2GB | 4GB |
| Disco | 20GB | 50GB |
| CPU | 2 cores | 4 cores |

### Extensiones PHP necesarias
```
php-mysqlnd
php-mbstring
php-xml
php-zip
php-gd
php-curl
php-json
```

## Pre-instalación

### 1. Actualizar sistema
```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
```

### 2. Instalar PHP 8.1
```bash
# Ubuntu/Debian
sudo apt install -y php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml php8.1-zip

# CentOS/RHEL
sudo yum install -y php php-fpm php-mysql php-mbstring php-xml php-zip
```

### 3. Instalar MySQL 8.0
```bash
# Ubuntu/Debian
sudo apt install -y mysql-server

# CentOS/RHEL
sudo yum install -y mysql-server

# Seguridad inicial
sudo mysql_secure_installation
```

### 4. Instalar Nginx
```bash
# Ubuntu/Debian
sudo apt install -y nginx

# CentOS/RHEL
sudo yum install -y nginx
```

## Instalación de la Aplicación

### 1. Clonar repositorio
```bash
cd /var/www
sudo git clone <url> sdfei
sudo chown -R www-data:www-data sdfei
```

### 2. Configurar Laravel
```bash
cd /var/www/sdfei/laravel-app

# Instalar dependencias
sudo -u www-data composer install --no-dev --optimize-autoloader

# Configurar entorno
cp .env.example .env
sudo -u www-data php artisan key:generate

# Editar .env con credenciales de producción
nano .env
```

### 3. Configurar base de datos
```bash
# Crear base de datos
mysql -u root -p
CREATE DATABASE compuvargas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'sdfei'@'localhost' IDENTIFIED BY 'contraseña_segura';
GRANT ALL PRIVILEGES ON compuvargas.* TO 'sdfei'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Ejecutar migraciones
php artisan migrate

# Migrar datos legacy
php artisan db:seed --class=MigrationFromLegacySeeder
php artisan db:seed --class=PostMigrationVerificationSeeder
```

### 4. Configurar permisos
```bash
cd /var/www/sdfei

# Permisos de Laravel
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

## Configuración Nginx

### Configuración del sitio
```nginx
server {
    listen 80;
    server_name tu-dominio.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name tu-dominio.com;

    root /var/www/sdfei/laravel-app/public;
    index index.php;

    # SSL
    ssl_certificate /etc/letsencrypt/live/tu-dominio.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/tu-dominio.com/privkey.pem;

    # Headers de seguridad
    add_header X-Frame-Options "DENY";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Activar sitio
```bash
sudo ln -s /etc/nginx/sites-available/sdfei /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

## SSL con Let's Encrypt

```bash
# Instalar certbot
sudo apt install -y certbot python3-certbot-nginx

# Obtener certificado
sudo certbot --nginx -d tu-dominio.com

# Renovación automática
sudo crontab -e
# Agregar: 0 12 * * * /usr/bin/certbot renew --quiet
```

## Backups

### Backup de base de datos
```bash
# Script de backup
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u sdfei -p compuvargas | gzip > /backups/sdfei_$DATE.sql.gz

# Mantener solo últimos 30 días
find /backups -name "sdfei_*.sql.gz" -mtime +30 -delete
```

### Cron de backups
```bash
# Ejecutar diariamente a las 2 AM
0 2 * * * /var/www/sdfei/scripts/backup.sh
```

## Rendimiento

### Optimizar Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Configurar PHP-FPM
```ini
; /etc/php/8.1/fpm/pool.d/www.conf
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500
```

## Monitoreo

### Logs de errores
```bash
# Laravel
tail -f /var/www/sdfei/laravel-app/storage/logs/laravel.log

# Nginx
tail -f /var/log/nginx/error.log

# PHP-FPM
tail -f /var/log/php8.1-fpm.log
```

### Monitoreo de seguridad
```bash
# Logs de seguridad
tail -f /var/www/sdfei/TIENDA/logs/security.log

# Intentos de login
grep "LOGIN" /var/www/sdfei/TIENDA/logs/security.log
```

## Troubleshooting

### Error 500
1. Verificar permisos de `storage/` y `bootstrap/cache/`
2. Verificar `.env` (APP_KEY, DB credentials)
3. Verificar logs: `tail -f storage/logs/laravel.log`

### Error de conexión a BD
1. Verificar MySQL está corriendo: `systemctl status mysql`
2. Verificar credenciales en `.env`
3. Verificar que el usuario tiene permisos

### Lentitud
1. Habilitar cache: `php artisan config:cache`
2. Verificar índices en BD
3. Revisar logs de lentitud en MySQL
