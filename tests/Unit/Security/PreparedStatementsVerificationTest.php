<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * Tests Post-Fix: Verificación de Prepared Statements
 *
 * Estos tests DEBEN PASAR después de aplicar los fixes de seguridad.
 * Verifican que TODOS los archivos con input de usuario usan prepared statements.
 */
class PreparedStatementsVerificationTest extends TestCase
{
    /**
     * @dataProvider ajaxFilesProvider
     */
    public function test_ajax_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    /**
     * @dataProvider popupFilesProvider
     */
    public function test_popup_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    /**
     * @dataProvider modificarFilesProvider
     */
    public function test_modificar_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    /**
     * @dataProvider grabarFilesProvider
     */
    public function test_grabar_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    /**
     * @dataProvider actualizarFilesProvider
     */
    public function test_actualizar_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    /**
     * @dataProvider otrosArchivosProvider
     */
    public function test_other_fixed_files_use_prepared_statements(string $file): void
    {
        $path = TIENDA_PHP . '/' . $file;
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: $file");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "$file debe usar prepare()");
    }

    public function test_validar_usuario_uses_prepared_statements_and_password_verify(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        $this->assertStringContainsString('->prepare(', $content, "validarUsuario.php debe usar prepare()");
        $this->assertStringContainsString('password_verify(', $content, "validarUsuario.php debe usar password_verify()");
    }

    /**
     * VERIFICACIÓN GLOBAL: Todos los archivos PHP con input de usuario usan prepared statements
     */
    public function test_all_input_files_now_use_prepared_statements(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithoutPrepared = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            $basename = basename($file);

            if (strpos($content, '$_POST') === false &&
                strpos($content, '$_GET') === false &&
                strpos($content, '$_REQUEST') === false) {
                continue;
            }

            if (strpos($content, 'mysqli_query') === false &&
                strpos($content, '->query') === false &&
                strpos($content, '->prepare') === false) {
                continue;
            }

            if (strpos($content, '->prepare(') === false) {
                $filesWithoutPrepared[] = $basename;
            }
        }

        $this->assertEmpty(
            $filesWithoutPrepared,
            "Archivos que aún NO usan prepared statements: " . implode(', ', $filesWithoutPrepared)
        );
    }

    // --- Data Providers ---

    public static function ajaxFilesProvider(): array
    {
        return [
            ['retornaDatosCliente.php'],
            ['retornaDatosProductos.php'],
            ['retornaDatosProveedor.php'],
            ['retornaDatosProveedor2.php'],
            ['retornaDatosProductoAjax.php'],
            ['retornaDatosProductoCoAjax.php'],
            ['retornaDatosProductoNVAjax.php'],
            ['RetornaDatosProducto.php'],
            ['RetornaDatosProductoCompra.php'],
            ['retornaDatosCuentasContables.php'],
            ['retornaDatosContabVentas.php'],
            ['retornaFacturasProveedores.php'],
            ['RetornaDatosMovInv.php'],
            ['RetornaFecAlm.php'],
            ['RetornaCuantasEfectivo.php'],
        ];
    }

    public static function popupFilesProvider(): array
    {
        return [
            ['popup_buscar_producto.php'],
            ['popup_buscar_producto_inv.php'],
            ['popup_cliente.php'],
            ['popup_proveedor.php'],
            ['popup_representante.php'],
            ['popup_estudiante.php'],
            ['popup_detalle_factura.php'],
            ['popup_detalle_factura_proveedor.php'],
            ['popup_producto.php'],
            ['popup_curso.php'],
            ['popup_materia.php'],
            ['popup_usuario.php'],
            ['PopupBuscaProducto.php'],
            ['PopupBuscarProveedor.php'],
            ['PopupComprasProveedor.php'],
            ['PopupProveedorFactura.php'],
            ['PopupProveedorsFactura.php'],
            ['PopupSeriesProducto.php'],
            ['PopupSeriesProductoFac.php'],
            ['PopupSeriesProductoNV.php'],
            ['PopupSeriesProveedor.php'],
            ['PopupSeriesProveedorFac.php'],
            ['PopupStockAlmacen.php'],
            ['PopupStockProducto.php'],
            ['popup_stock_productos.php'],
            ['popup_stock_proveedor.php'],
            ['popup_stock_proveedors.php'],
            ['popup_stock_representante.php'],
        ];
    }

    public static function modificarFilesProvider(): array
    {
        return [
            ['ModificarCliente.php'],
            ['ModificarProducto.php'],
            ['ModificarProveedor.php'],
            ['ModificarUsuarios.php'],
            ['ModificarAlmacen.php'],
            ['ModificarCategoria.php'],
            ['ModificarCaja.php'],
            ['ModificarAutor.php'],
            ['ModificarAlumnos.php'],
            ['ModificarUsuarios___.php'],
        ];
    }

    public static function grabarFilesProvider(): array
    {
        return [
            ['GrabarFactura.php'],
            ['GrabarProducto.php'],
            ['GrabarProveedor.php'],
            ['GrabarClienteFac.php'],
            ['GrabarFacturaProveedor.php'],
            ['GrabarNotaCredito.php'],
            ['GrabarNotaVenta.php'],
            ['GrabarRetencion.php'],
            ['GrabarCuadre.php'],
            ['GrabarMovimientoInventarios.php'],
            ['GrabarBanco.php'],
            ['GrabarTrasladoEntrada.php'],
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

    public static function actualizarFilesProvider(): array
    {
        return [
            ['ActualizarAlmacen.php'],
            ['ActualizarAlumno.php'],
            ['ActualizarAutor.php'],
            ['ActualizarCategoria.php'],
            ['ActualizarCentroCosto.php'],
            ['ActualizarCuenta.php'],
            ['ActualizarClave.php'],
            ['ActualizarCliente.php'],
            ['ActualizarColegio.php'],
            ['ActualizarContrasena.php'],
            ['ActualizarCurso.php'],
            ['ActualizarEditorial.php'],
            ['ActualizarImpuesto.php'],
            ['ActualizarMarca.php'],
            ['ActualizarMateria.php'],
            ['ActualizarNivel.php'],
            ['ActualizarPeriodoLectivo.php'],
            ['ActualizarProducto.php'],
            ['ActualizarProveedor.php'],
            ['ActualizarRepresentante.php'],
            ['ActualizarSubCategoria.php'],
            ['ActualizarTurno.php'],
            ['ActualizarUsuario.php'],
            ['ActualizaUsuario.php'],
        ];
    }

    public static function otrosArchivosProvider(): array
    {
        return [
            ['MostrarAlumnos.php'],
            ['actualizastock.php'],
            ['CambiarClave.php'],
            ['EstadoCuentaCliente.php'],
            ['EstadoCuentaxAlumno.php'],
            ['RegistroPagos.php'],
            ['retornaDatosClientes2.php'],
            ['BuscarClienteAjax.php'],
            ['SystemProfile.php'],
            ['IngresosMercaderias.php'],
            ['ContabilizarVentas.php'],
        ];
    }
}
