<?php
declare(strict_types=1);

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2) . '/bootstrap.php';

/**
 * Tests de Integración: Conexión y operaciones con BD de prueba
 *
 * IMPORTANTE: Estos tests requieren MySQL/MariaDB corriendo.
 * Configurar variables de entorno:
 *   TEST_DB_HOST=localhost
 *   TEST_DB_NAME=compuvargas_test
 *   TEST_DB_USER=root
 *   TEST_DB_PASS=
 */
class DatabaseIntegrationTest extends TestCase
{
    private static ?\mysqli $conexion = null;

    public static function setUpBeforeClass(): void
    {
        self::$conexion = createTestConnection();
    }

    public static function tearDownAfterClass(): void
    {
        if (self::$conexion) {
            self::$conexion->query("DROP DATABASE IF EXISTS " . DB_NAME);
            self::$conexion->close();
        }
    }

    private function skipIfNoDb(): void
    {
        if (self::$conexion === null) {
            $this->markTestSkipped("MySQL no disponible. Configurar TEST_DB_* env vars.");
        }
    }

    public function test_connection_works(): void
    {
        $this->skipIfNoDb();
        $this->assertNotNull(self::$conexion);
        $this->assertEquals(0, self::$conexion->connect_errno);
    }

    public function test_utf8_charset(): void
    {
        $this->skipIfNoDb();
        $result = self::$conexion->query("SELECT @@character_set_client");
        $row = $result->fetch_assoc();
        $this->assertStringContainsString('utf8', $row['@@character_set_client']);
    }

    public function test_prepared_statement_execution(): void
    {
        $this->skipIfNoDb();

        self::$conexion->query("CREATE TABLE IF NOT EXISTS test_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $stmt = self::$conexion->prepare("INSERT INTO test_users (username, password) VALUES (?, ?)");
        $username = 'test_user_' . uniqid();
        $password = password_hash('testpass123', PASSWORD_BCRYPT);
        $stmt->bind_param("ss", $username, $password);
        $result = $stmt->execute();
        $this->assertTrue($result);
        $stmt->close();

        $stmt = self::$conexion->prepare("SELECT * FROM test_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $rs = $stmt->get_result();
        $this->assertEquals(1, $rs->num_rows);
        $row = $rs->fetch_assoc();
        $this->assertEquals($username, $row['username']);
        $this->assertTrue(password_verify('testpass123', $row['password']));
        $stmt->close();
    }

    public function test_sql_injection_prevented_by_prepared_statement(): void
    {
        $this->skipIfNoDb();

        $stmt = self::$conexion->prepare("SELECT * FROM test_users WHERE username = ?");
        $maliciousInput = "'; DROP TABLE test_users; --";
        $stmt->bind_param("s", $maliciousInput);
        $stmt->execute();
        $rs = $stmt->get_result();
        $this->assertEquals(0, $rs->num_rows);
        $stmt->close();

        $check = self::$conexion->query("SHOW TABLES LIKE 'test_users'");
        $this->assertEquals(1, $check->num_rows);
    }

    public function test_password_hash_and_verify(): void
    {
        $password = 'MiClaveSegura123!';
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $this->assertNotEquals($password, $hash);
        $this->assertTrue(password_verify($password, $hash));
        $this->assertFalse(password_verify('wrongpassword', $hash));
    }

    public function test_transaction_rollback(): void
    {
        $this->skipIfNoDb();

        self::$conexion->begin_transaction();

        $stmt = self::$conexion->prepare("INSERT INTO test_users (username, password) VALUES (?, ?)");
        $tempUser = 'temp_user_' . uniqid();
        $stmt->bind_param("ss", $tempUser, password_hash('temp', PASSWORD_BCRYPT));
        $stmt->execute();
        $stmt->close();

        self::$conexion->rollback();

        $stmt = self::$conexion->prepare("SELECT COUNT(*) as cnt FROM test_users WHERE username = ?");
        $stmt->bind_param("s", $tempUser);
        $stmt->execute();
        $rs = $stmt->get_result();
        $row = $rs->fetch_assoc();
        $this->assertEquals(0, (int)$row['cnt']);
        $stmt->close();
    }
}
