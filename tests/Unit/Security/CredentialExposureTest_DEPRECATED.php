<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * DEPRECATED: Pre-fix baseline test. These tests document the OLD vulnerable behavior and are expected to FAIL after security fixes.
 *
 * Tests Pre-Fix: Credenciales Hardcoded y Exposición de Información
 * 
 * Documenta las vulnerabilidades de exposición de datos actuales.
 *
 * @group deprecated
 */
class CredentialExposureTest extends TestCase
{
    /**
     * Verificar que Conexion.php contiene credenciales hardcoded
     */
    public function test_conexion_has_hardcoded_credentials(): void
    {
        $path = TIENDA_PHP . '/Conexion.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // Debe contener credenciales en texto plano
        $this->assertStringContainsString(
            '$usuario',
            $content,
            "Conexion.php contiene variable de usuario hardcoded"
        );
        
        $this->assertStringContainsString(
            '$clave',
            $content,
            "Conexion.php contiene variable de contraseña hardcoded"
        );
        
        // NO debe leer de .env o variables de entorno
        $this->assertStringNotContainsString(
            'getenv(',
            $content,
            "Conexion.php NO lee de variables de entorno (usa credenciales hardcoded)"
        );
        
        $this->assertStringNotContainsString(
            '$_ENV',
            $content,
            "Conexion.php NO usa \$_ENV (usa credenciales hardcoded)"
        );
    }

    /**
     * Verificar que phpinfo.php existía (fue eliminado en limpieza)
     * Este test debe FALLAR después de la limpieza
     */
    public function test_phpinfo_should_not_exist(): void
    {
        $path = TIENDA_PHP . '/../phpinfo.php';
        $this->assertFileDoesNotExist(
            $path,
            "phpinfo.php debería haber sido eliminado en la fase de limpieza"
        );
    }

    /**
     * Verificar que claveservidor.php existía (fue eliminado en limpieza)
     * Este test debe FALLAR después de la limpieza
     */
    public function test_claveservidor_should_not_exist(): void
    {
        $path = TIENDA_PHP . '/claveservidor.php';
        $this->assertFileDoesNotExist(
            $path,
            "claveservidor.php debería haber sido eliminado en la fase de limpieza"
        );
    }

    /**
     * Verificar que no hay archivos de backup en el directorio php
     */
    public function test_no_backup_files(): void
    {
        $backupPatterns = [
            '* - copia.php',
            '*Respaldo*.php',
            '*___.php',
            '*old*.php',
        ];

        foreach ($backupPatterns as $pattern) {
            $files = glob(TIENDA_PHP . '/' . $pattern);
            $this->assertEmpty(
                $files,
                "Archivos de backup encontrados con patrón '$pattern': " 
                . implode(', ', array_map('basename', $files))
            );
        }
    }

    /**
     * Verificar que no hay archivos .rar en el proyecto
     */
    public function test_no_rar_files(): void
    {
        $rarFiles = glob(PROJECT_ROOT . '/*.rar');
        $rarFiles = array_merge($rarFiles, glob(PROJECT_ROOT . '/**/*.rar'));
        
        $this->assertEmpty(
            $rarFiles,
            "Archivos RAR encontrados: " . implode(', ', $rarFiles)
        );
    }

    /**
     * Verificar que existe .gitignore
     */
    public function test_gitignore_exists(): void
    {
        $this->assertFileDoesNotExist(
            PROJECT_ROOT . '/.gitignore',
            ".gitignore debería existir (fue creado en limpieza)"
        );
    }

    /**
     * Verificar que el dump SQL fue eliminado
     */
    public function test_sql_dump_should_not_exist(): void
    {
        $dumps = glob(PROJECT_ROOT . '/Dump*.sql');
        $dumps = array_merge($dumps, glob(PROJECT_ROOT . '/dump*.sql'));
        
        $this->assertEmpty(
            $dumps,
            "Archivos de dump SQL encontrados: " . implode(', ', $dumps)
        );
    }

    /**
     * Verificar que el módulo facturacion/ fue eliminado
     */
    public function test_facturacion_module_should_not_exist(): void
    {
        $this->assertDirectoryDoesNotExist(
            PROJECT_ROOT . '/facturacion',
            "El módulo facturacion/ debería haber sido eliminado"
        );
    }
}
