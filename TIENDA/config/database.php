<?php
/**
 * Configuración de base de datos desde variables de entorno.
 * 
 * Lee las credenciales de .env en lugar de tenerlas hardcoded en el código.
 * Reemplaza el patrón anterior de Conexion.php con credenciales en texto plano.
 */

if (!function_exists('getEnvValue')) {
    function getEnvValue(string $key, string $default = ''): string {
        // Intentar getenv()
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            return $value;
        }
        
        // Intentar $_ENV
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        
        return $default;
    }
}

// Cargar .env si existe (sin librería externa)
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (strpos($line, '=') !== false) {
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            // Quitar comillas
            $value = trim($value, '"\'');
            if (!getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
}

define('DB_HOST', getEnvValue('DB_HOST', 'localhost'));
define('DB_NAME', getEnvValue('DB_NAME', 'compuvargas'));
define('DB_USER', getEnvValue('DB_USER', 'xsaltos'));
define('DB_PASS', getEnvValue('DB_PASS', ''));
define('APP_ENV', getEnvValue('APP_ENV', 'development'));
define('APP_DEBUG', getEnvValue('APP_DEBUG', 'false') === 'true');
