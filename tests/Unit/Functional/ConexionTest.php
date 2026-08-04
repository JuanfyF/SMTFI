<?php
declare(strict_types=1);

namespace Tests\Unit\Functional;

use PHPUnit\Framework\TestCase;

/**
 * Tests Pre-Fix: Funcionalidad de Conexión y Sesión
 * 
 * Documenta el comportamiento actual de conexión a BD y manejo de sesiones.
 */
class ConexionTest extends TestCase
{
    /**
     * Verificar que Conexion.php tiene la estructura actual
     */
    public function test_conexion_file_structure(): void
    {
        $path = TIENDA_PHP . '/Conexion.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // Debe usar mysqli (no PDO)
        $this->assertStringContainsString(
            'new mysqli(',
            $content,
            "Conexion.php usa mysqli (no PDO)"
        );
        
        // Debe tener la variable de conexión global
        $this->assertStringContainsString(
            '$conexion',
            $content,
            "Conexion.php define la variable \$conexion"
        );
    }

    /**
     * Verificar que los archivos incluyen Conexion.php
     */
    public function test_files_include_conexion(): void
    {
        $filesThatShouldInclude = [
            'retornaDatosCliente.php',
            'retornaDatosProductos.php',
            'validarUsuario.php',
            'verificaDatosUsuario.php',
            'ModificarCliente.php',
            'Facturacion.php',
        ];

        foreach ($filesThatShouldInclude as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            $this->assertStringContainsString(
                'Conexion.php',
                $content,
                "El archivo $file incluye Conexion.php"
            );
        }
    }

    /**
     * Verificar que el manejo de sesiones es inconsistente
     */
    public function test_session_handling_is_inconsistent(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithSession = [];
        $filesWithoutSession = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            $basename = basename($file);
            
            // Saltar archivos que son solo includes/templates
            if (strpos($content, 'mysqli_query') === false && 
                strpos($content, '$_POST') === false &&
                strpos($content, '$_GET') === false &&
                strpos($content, '$_REQUEST') === false) {
                continue;
            }
            
            if (hasSessionStart($content)) {
                $filesWithSession[] = $basename;
            } else {
                $filesWithoutSession[] = $basename;
            }
        }

        // Verificar que hay archivos SIN sesión (inconsistencia)
        $this->assertNotEmpty(
            $filesWithoutSession,
            "Debería haber archivos PHP SIN session_start (inconsistencia actual)"
        );
    }

    /**
     * Verificar que session_start() se llama en lugar incorrecto en algunos archivos
     */
    public function test_session_start_misplaced(): void
    {
        //=index.php tiene session_start() después de verificar $_SESSION
        $path = TIENDA_PHP . '/../index.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: index.php");
            return;
        }

        $content = file_get_contents($path);
        
        // Verificar que session_start() viene después de isset($_SESSION)
        $sessionCheckPos = strpos($content, 'isset($_SESSION');
        $sessionStartPos = strpos($content, 'session_start()');
        
        if ($sessionCheckPos !== false && $sessionStartPos !== false) {
            $this->assertGreaterThan(
                $sessionCheckPos,
                $sessionStartPos,
                "index.php tiene session_start() DESPUÉS de verificar \$_SESSION (bug)"
            );
        }
    }
}
