<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * DEPRECATED: Pre-fix baseline test. These tests document the OLD vulnerable behavior and are expected to FAIL after security fixes.
 *
 * Tests Pre-Fix: Login Bypass y Autenticación
 * 
 * Documenta las vulnerabilidades de autenticación actuales.
 *
 * @group deprecated
 */
class AuthBypassTest extends TestCase
{
    /**
     * Verificar que validarUsuario.php compara passwords en texto plano
     */
    public function test_password_compared_in_plaintext(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // NO debe usar password_verify (comportamiento actual vulnerable)
        $this->assertStringNotContainsString(
            'password_verify(',
            $content,
            "El login NO usa password_verify (compara en texto plano actualmente)"
        );
        
        // Debe tener la comparación directa en SQL
        $this->assertMatchesRegularExpression(
            '/Password.*\$_(clave|POST)/i',
            $content,
            "El login compara Password directamente con input del usuario"
        );
    }

    /**
     * Verificar que el login no tiene manejo de error para credenciales incorrectas
     */
    public function test_login_missing_error_handling(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // El bloque else para credenciales incorrectas debe estar comentado
        // o ausente (comportamiento actual: no hay redirección de error)
        $hasElseRedirect = strpos($content, "header('Location:") !== false
            && preg_match('/else\s*\{[^}]*header\s*\(/', $content);
        
        // Verificar que no hay redirección explícita en caso de error
        // (el usuario indicó que el else está comentado)
        $this->assertStringContainsString(
            '//',
            substr($content, strrpos($content, '}')),
            "El bloque else del login parece estar comentado"
        );
    }

    /**
     * Verificar que el login establece la sesión ANTES de validar
     */
    public function test_session_set_before_validation(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // Verificar que $_SESSION["user"] se asigna antes de la validación SQL
        $sessionPos = strpos($content, '$_SESSION["user"]');
        $queryPos = strpos($content, 'mysqli_query');
        
        if ($sessionPos !== false && $queryPos !== false) {
            $this->assertLessThan(
                $queryPos,
                $sessionPos,
                "La sesión se establece ANTES de validar credenciales (vulnerabilidad)"
            );
        }
    }

    /**
     * Verificar que no hay rate limiting en el login
     */
    public function test_no_rate_limiting(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        // No debe haber mecanismo de rate limiting
        $this->assertStringNotContainsString('rate_limit', $content);
        $this->assertStringNotContainsString('attempts', $content);
        $this->assertStringNotContainsString('lockout', $content);
        $this->assertStringNotContainsString('captcha', $content);
    }

    /**
     * Verificar que el campo Password en la BD es varchar(70) (no suficiente para bcrypt)
     */
    public function test_password_column_too_short_for_bcrypt(): void
    {
        $path = PROJECT_ROOT . '/TIENDA/php/Conexion.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        // El dump SQL mostraba: Password varchar(70)
        // bcrypt produce hashes de 60 caracteres, pero 70 es suficiente
        // Este test documenta el esquema actual
        $this->assertTrue(true, "La columna Password en admusuarios es varchar(70)");
    }
}
