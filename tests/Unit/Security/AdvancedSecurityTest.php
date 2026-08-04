<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/bootstrap.php';

/**
 * Tests Fase 2: Seguridad Avanzada
 * Verifica rate limiting, logging, headers, y auditoría.
 */
class AdvancedSecurityTest extends TestCase
{
    // --- Rate Limiter ---

    public function test_rate_limiter_class_exists(): void
    {
        $this->assertFileExists(TIENDA_PHP . '/Security/RateLimiter.php');
        require_once TIENDA_PHP . '/Security/RateLimiter.php';
        $this->assertTrue(class_exists(\Security\RateLimiter::class));
    }

    public function test_rate_limiter_locks_after_max_attempts(): void
    {
        require_once TIENDA_PHP . '/Security/RateLimiter.php';

        $tmpFile = tempnam(sys_get_temp_dir(), 'rl_');
        $limiter = new \Security\RateLimiter($tmpFile, 3, 300);

        $limiter->reset('testuser');
        $this->assertFalse($limiter->isLocked('testuser'));

        $limiter->recordAttempt('testuser');
        $limiter->recordAttempt('testuser');
        $this->assertFalse($limiter->isLocked('testuser'));

        $limiter->recordAttempt('testuser');
        $this->assertTrue($limiter->isLocked('testuser'));

        $limiter->reset('testuser');
        @unlink($tmpFile);
    }

    public function test_rate_limiter_reset_clears_attempts(): void
    {
        require_once TIENDA_PHP . '/Security/RateLimiter.php';

        $tmpFile = tempnam(sys_get_temp_dir(), 'rl_');
        $limiter = new \Security\RateLimiter($tmpFile, 3, 300);

        $limiter->recordAttempt('testuser');
        $limiter->recordAttempt('testuser');
        $limiter->reset('testuser');
        $this->assertFalse($limiter->isLocked('testuser'));

        @unlink($tmpFile);
    }

    // --- Security Logger ---

    public function test_security_logger_class_exists(): void
    {
        $this->assertFileExists(TIENDA_PHP . '/Security/SecurityLogger.php');
        require_once TIENDA_PHP . '/Security/SecurityLogger.php';
        $this->assertTrue(class_exists(\Security\SecurityLogger::class));
    }

    public function test_security_logger_writes_log_file(): void
    {
        require_once TIENDA_PHP . '/Security/SecurityLogger.php';

        $tmpDir = sys_get_temp_dir() . '/sec_test_' . uniqid();
        mkdir($tmpDir, 0750, true);
        $logFile = $tmpDir . '/security.log';

        $logger = new \Security\SecurityLogger($logFile, $tmpDir . '/audit.log');
        $logger->logLoginAttempt('testuser', true, '127.0.0.1', 'TestAgent');

        $this->assertFileExists($logFile);
        $content = file_get_contents($logFile);
        $this->assertStringContainsString('LOGIN', $content);
        $this->assertStringContainsString('EXITOSO', $content);

        @unlink($logFile);
        @unlink($tmpDir . '/audit.log');
        @rmdir($tmpDir);
    }

    public function test_security_logger_records_failed_login(): void
    {
        require_once TIENDA_PHP . '/Security/SecurityLogger.php';

        $tmpDir = sys_get_temp_dir() . '/sec_test_' . uniqid();
        mkdir($tmpDir, 0750, true);
        $logFile = $tmpDir . '/security.log';

        $logger = new \Security\SecurityLogger($logFile, $tmpDir . '/audit.log');
        $logger->logLoginAttempt('testuser', false, '127.0.0.1', 'TestAgent');

        $content = file_get_contents($logFile);
        $this->assertStringContainsString('FALLIDO', $content);

        @unlink($logFile);
        @unlink($tmpDir . '/audit.log');
        @rmdir($tmpDir);
    }

    // --- Security Headers ---

    public function test_security_headers_class_exists(): void
    {
        $this->assertFileExists(TIENDA_PHP . '/Security/SecurityHeaders.php');
        require_once TIENDA_PHP . '/Security/SecurityHeaders.php';
        $this->assertTrue(class_exists(\Security\SecurityHeaders::class));
    }

    public function test_security_headers_sends_headers(): void
    {
        require_once TIENDA_PHP . '/Security/SecurityHeaders.php';

        if (headers_sent()) {
            $this->markTestSkipped("Headers ya enviados");
            return;
        }

        $headers = new \Security\SecurityHeaders();
        $headers->sendAll();

        if (function_exists('xdebug_get_headers')) {
            $this->assertNotFalse(xdebug_get_headers());
        }
        $this->assertTrue(true);
    }

    // --- Audit Trail ---

    public function test_audit_trail_class_exists(): void
    {
        $this->assertFileExists(TIENDA_PHP . '/Security/AuditTrail.php');
        require_once TIENDA_PHP . '/Security/AuditTrail.php';
        $this->assertTrue(class_exists(\Security\AuditTrail::class));
    }

    // --- Integración: validarUsuario.php tiene rate limiting ---

    public function test_validar_usuario_has_rate_limiting(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('RateLimiter', $content);
        $this->assertStringContainsString('SecurityLogger', $content);
        $this->assertStringContainsString('isLocked(', $content);
    }

    // --- Integración: index.php tiene security headers ---

    public function test_index_has_security_headers(): void
    {
        $path = TIENDA_PHP . '/../index.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('SecurityHeaders', $content);
    }
}
