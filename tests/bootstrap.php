<?php
/**
 * Bootstrap para PHPUnit — Tests Pre-Fix (Fase 1)
 * 
 * Estos tests capturan el comportamiento ACTUAL del sistema (vulnerable)
 * para usar como baseline antes de aplicar los fixes de seguridad.
 */

// Configuración de la base de datos de pruebas
// IMPORTANTE: Usar una base de datos de PRUEBA, no la de producción
define('DB_HOST', getenv('TEST_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('TEST_DB_NAME') ?: 'compuvargas_test');
define('DB_USER', getenv('TEST_DB_USER') ?: 'root');
define('DB_PASS', getenv('TEST_DB_PASS') ?: '');

// Ruta base del proyecto
define('PROJECT_ROOT', dirname(__DIR__));
define('TIENDA_PHP', PROJECT_ROOT . '/TIENDA/php');

// Autoload básico
require_once PROJECT_ROOT . '/vendor/autoload.php';

/**
 * Helper para crear una conexión de prueba
 */
function createTestConnection(): ?mysqli {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($conexion->connect_error) {
        return null;
    }
    $conexion->set_charset("utf8mb4");
    // Crear/seleccionar BD de prueba
    $conexion->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    $conexion->select_db(DB_NAME);
    return $conexion;
}

/**
 * Helper para模拟 REQUEST sin ejecutar el archivo completo
 * Retorna el contenido que el PHP produciría
 */
function simulatePhpFile(string $filePath, array $post = [], array $get = [], array $request = []): string {
    // Guardar superglobales actuales
    $_POST_BACKUP = $_POST;
    $_GET_BACKUP = $_GET;
    $_REQUEST_BACKUP = $_REQUEST;
    $_SERVER_BACKUP = $_SERVER;
    $_SESSION_BACKUP = $_SESSION ?? [];

    // Establecer superglobales de prueba
    $_POST = $post;
    $_GET = $get;
    $_REQUEST = array_merge($get, $post, $request);
    $_SERVER['REQUEST_METHOD'] = !empty($post) ? 'POST' : 'GET';

    // Capturar output
    ob_start();
    try {
        // Incluir el archivo en un scope aislado para capturar errores
        include $filePath;
    } catch (\Throwable $e) {
        // Ignorar errores de output (headers already sent, etc.)
    }
    $output = ob_get_clean();

    // Restaurar superglobales
    $_POST = $_POST_BACKUP;
    $_GET = $_GET_BACKUP;
    $_REQUEST = $_REQUEST_BACKUP;
    $_SERVER = $_SERVER_BACKUP;
    $_SESSION = $_SESSION_BACKUP;

    return $output;
}

/**
 * Helper para verificar si un archivo contiene patrones de SQL injection
 */
function hasSqlInjectionPattern(string $content): bool {
    $patterns = [
        '/\$_POST\[.*\].*\./',           // $_POST concatenado
        '/\$_GET\[.*\].*\./',             // $_GET concatenado
        '/\$_REQUEST\[.*\].*\./',         // $_REQUEST concatenado
        '/LIKE.*%\.*\.\s*\$_/',           // LIKE con concatenación
        '/values\s*\(\s*\$/i',            // INSERT con variables directas
        '/WHERE.*=\s*\$/i',               // WHERE con variable directa
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $content)) {
            return true;
        }
    }
    return false;
}

/**
 * Helper para verificar si un archivo usa prepared statements
 */
function usesPreparedStatements(string $content): bool {
    return strpos($content, '->prepare(') !== false 
        || strpos($content, '->bind_param(') !== false;
}

/**
 * Helper para verificar si un archivo usa htmlspecialchars
 */
function usesHtmlspecialchars(string $content): bool {
    return strpos($content, 'htmlspecialchars(') !== false;
}

/**
 * Helper para verificar si un archivo tiene session_start
 */
function hasSessionStart(string $content): bool {
    return preg_match('/session_start\s*\(/i', $content);
}

/**
 * Helper para verificar si un archivo tiene verificación de sesión
 */
function hasSessionCheck(string $content): bool {
    return strpos($content, '$_SESSION') !== false 
        && (strpos($content, "isset(\$_SESSION") !== false 
            || strpos($content, "!isset(\$_SESSION") !== false);
}
