<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * Tests Post-Fix: Verificación de CSRF, XSS y Seguridad General
 */
class SecurityVerificationTest extends TestCase
{
    // --- Login/Auth ---

    public function test_login_uses_password_verify(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('password_verify(', $content);
    }

    public function test_login_has_error_handling(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('error=1', $content);
    }

    public function test_session_set_after_validation(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $verifyPos = strpos($content, 'password_verify(');
        $sessionPos = strpos($content, '$_SESSION["user"]');

        if ($verifyPos !== false && $sessionPos !== false) {
            $this->assertGreaterThan($verifyPos, $sessionPos);
        }
    }

    // --- CSRF ---

    public function test_csrf_helper_exists(): void
    {
        $this->assertFileExists(TIENDA_PHP . '/csrf.php');
    }

    /**
     * @dataProvider grabarFilesCsrfProvider
     */
    public function test_grabar_files_use_csrf(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('verify_csrf()', $content, "$file debe usar verify_csrf()");
    }

    /**
     * @dataProvider formFilesCsrfProvider
     */
    public function test_form_files_have_csrf_field(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('csrf_field()', $content, "$file debe incluir csrf_field()");
    }

    // --- .env / Config ---

    public function testConexion_reads_from_env(): void
    {
        $path = TIENDA_PHP . '/Conexion.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('config/database.php', $content);
        $this->assertStringNotContainsString('$clave = "xsaltos"', $content);
    }

    public function test_env_and_gitignore(): void
    {
        $this->assertFileExists(PROJECT_ROOT . '/TIENDA/.env');
        $this->assertFileExists(PROJECT_ROOT . '/.gitignore');

        $gitignore = file_get_contents(PROJECT_ROOT . '/.gitignore');
        $this->assertStringContainsString('.env', $gitignore);
    }

    // --- Archivos eliminados ---

    public function test_phpinfo_does_not_exist(): void
    {
        $this->assertFileDoesNotExist(TIENDA_PHP . '/../phpinfo.php');
    }

    public function test_claveservidor_does_not_exist(): void
    {
        $this->assertFileDoesNotExist(TIENDA_PHP . '/claveservidor.php');
    }

    public function test_facturacion_module_does_not_exist(): void
    {
        $this->assertDirectoryDoesNotExist(PROJECT_ROOT . '/facturacion');
    }

    public function test_no_backup_files(): void
    {
        $backupFiles = glob(TIENDA_PHP . '/*copia*.php');
        $backupFiles = array_merge($backupFiles, glob(TIENDA_PHP . '/*Respaldo*.php'));
        $backupFiles = array_merge($backupFiles, glob(TIENDA_PHP . '*___.php'));

        $this->assertEmpty($backupFiles);
    }

    public function test_password_migration_script_exists(): void
    {
        $this->assertFileExists(PROJECT_ROOT . '/TIENDA/scripts/migrate_passwords.php');
    }

    // --- Global XSS Verification ---

    public function test_all_input_files_use_htmlspecialchars(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithoutEscaping = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            $basename = basename($file);

            if (strpos($content, 'mysqli_query') === false &&
                strpos($content, '->query') === false &&
                strpos($content, '->prepare') === false) {
                continue;
            }

            if (strpos($content, '$row') === false && strpos($content, '$result') === false) {
                continue;
            }

            if (strpos($content, 'htmlspecialchars(') === false) {
                $filesWithoutEscaping[] = $basename;
            }
        }

        $this->assertEmpty(
            $filesWithoutEscaping,
            "Archivos que aún NO usan htmlspecialchars: " . implode(', ', $filesWithoutEscaping)
        );
    }

    // --- Data Providers ---

    public static function grabarFilesCsrfProvider(): array
    {
        return [
            ['GrabarFactura.php'],
            ['GrabarProducto.php'],
            ['GrabarProveedor.php'],
            ['GrabarClienteFac.php'],
            ['GrabarNotaVenta.php'],
            ['GrabarAlmacen.php'],
            ['GrabarAsignacion.php'],
            ['GrabarAutor.php'],
            ['GrabarCaja.php'],
            ['GrabarCategoria.php'],
            ['GrabarCentroCosto.php'],
            ['GrabarCliente.php'],
            ['GrabarColegio.php'],
            ['GrabarEditorial.php'],
            ['GrabarImpuesto.php'],
            ['GrabarMarca.php'],
            ['GrabarNuevaCuenta.php'],
            ['GrabarNuevoAlumno.php'],
            ['GrabarNuevoPeriodoLectivo.php'],
            ['GrabarNuevoRepresentante.php'],
            ['GrabarSeries.php'],
            ['GrabarSeriesPr.php'],
            ['grabarskill.php'],
            ['GrabarSubCategoria.php'],
            ['GrabarSubCateg.php'],
            ['GrabarSystemProfile.php'],
            ['GrabarTurno.php'],
            ['GrabarUsuario.php'],
            ['GrabaNuevoCurso.php'],
            ['GrabaRegistrosPago.php'],
        ];
    }

    public static function formFilesCsrfProvider(): array
    {
        return [
            ['Facturacion.php'],
            ['ModificarCliente.php'],
            ['ModificarProducto.php'],
            ['ModificarProveedor.php'],
            ['ModificarUsuarios.php'],
            ['NuevoCliente.php'],
            ['NuevoProducto.php'],
            ['NuevoProveedor.php'],
            ['NuevoUsuario.php'],
            ['NuevoCategoria.php'],
            ['NuevoMarca.php'],
            ['index.php'],
        ];
    }
}
