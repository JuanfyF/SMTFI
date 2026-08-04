<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * DEPRECATED: Pre-fix baseline test. These tests document the OLD vulnerable behavior and are expected to FAIL after security fixes.
 *
 * Tests Pre-Fix: SQL Injection
 * 
 * Estos tests documentan las vulnerabilidades de SQL Injection ACTUALES.
 * Deben PASAR con el código vulnerable.
 * Después de los fixes, estos tests deben FALLAR (porque las vulnerabilidades estarán corregidas).
 *
 * @group deprecated
 */
class SqlInjectionTest extends TestCase
{
    /**
     * Verificar que los archivos CRÍTICOS (sin sesión) contienen SQL injection
     */
    public function test_critical_files_have_sql_injection_without_session(): void
    {
        $criticalFiles = [
            'MostrarAlumnos.php',
            'actualizastock.php',
        ];

        foreach ($criticalFiles as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // Debe tener queries SQL con concatenación directa
            $this->assertMatchesRegularExpression(
                '/\$_(POST|GET|REQUEST)\[.*\].*\./',
                $content,
                "El archivo $file contiene SQL injection (input concatenado directamente)"
            );
            
            // NO debe usar prepared statements (comportamiento actual vulnerable)
            $this->assertStringNotContainsString(
                '->prepare(',
                $content,
                "El archivo $file NO usa prepared statements (vulnerable actualmente)"
            );
        }
    }

    /**
     * Verificar que los archivos AJAX (retornaDatos*) tienen SQL injection
     */
    public function test_ajax_files_have_sql_injection(): void
    {
        $ajaxFiles = [
            'retornaDatosCliente.php' => 'Criterio',
            'retornaDatosProductos.php' => 'CodigoBarra',
            'retornaDatosProveedor.php' => 'ruc',
            'retornaDatosProveedor2.php' => 'Criterio',
            'retornaDatosProductoAjax.php' => 'Criterio',
            'retornaDatosProductoCoAjax.php' => 'Criterio',
            'retornaDatosProductoNVAjax.php' => 'Criterio',
            'RetornaDatosProducto.php' => 'Codigo',
            'RetornaDatosProductoCompra.php' => 'Codigo',
            'retornaDatosCuentasContables.php' => 'Criterio',
            'retornaDatosContabVentas.php' => 'criterio',
            'retornaFacturasProveedores.php' => 'Criterio',
            'RetornaDatosMovInv.php' => 'IdMov',
            'RetornaFecAlm.php' => 'IdMov',
            'RetornaCuantasEfectivo.php' => 'IdAsignacion',
        ];

        foreach ($ajaxFiles as $file => $param) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // Debe leer el parámetro del POST
            $this->assertStringContainsString(
                '$_' . (in_array($param, ['q']) ? 'GET' : 'POST'),
                $content,
                "El archivo $file lee el parámetro $param de user input"
            );
            
            // NO debe usar prepared statements
            $this->assertStringNotContainsString(
                '->prepare(',
                $content,
                "El archivo $file NO usa prepared statements (vulnerable actualmente)"
            );
        }
    }

    /**
     * Verificar que los archivos popup_* tienen SQL injection vía GET
     */
    public function test_popup_files_have_sql_injection_via_get(): void
    {
        $popupFiles = [
            'popup_buscar_producto.php',
            'popup_buscar_producto_inv.php',
            'popup_cliente.php',
            'popup_proveedor.php',
            'popup_representante.php',
            'popup_estudiante.php',
            'popup_detalle_factura.php',
            'popup_detalle_factura_proveedor.php',
            'popup_producto.php',
        ];

        foreach ($popupFiles as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // Debe leer de $_GET o $_REQUEST
            $hasInput = strpos($content, '$_GET') !== false || strpos($content, '$_REQUEST') !== false;
            $this->assertTrue(
                $hasInput,
                "El archivo $file lee de $_GET o $_REQUEST"
            );
            
            // NO debe usar prepared statements
            $this->assertStringNotContainsString(
                '->prepare(',
                $content,
                "El archivo $file NO usa prepared statements (vulnerable actualmente)"
            );
        }
    }

    /**
     * Verificar que los archivos Modificar_* tienen SQL injection vía REQUEST
     */
    public function test_modificar_files_have_sql_injection(): void
    {
        $modificarFiles = [
            'ModificarAlmacen.php',
            'ModificarAutor.php',
            'ModificarCaja.php',
            'ModificarCategoria.php',
            'ModificarCentroCosto.php',
            'ModificarCliente.php',
            'ModificarColegio.php',
            'ModificarCurso.php',
            'ModificarEditorial.php',
            'ModificarImpuesto.php',
            'ModificarMarca.php',
            'ModificarMaterias.php',
            'ModificarNivel.php',
            'ModificarPeriodoLectivo.php',
            'ModificarProducto.php',
            'ModificarProveedor.php',
            'ModificarRepresentante.php',
            'ModificarSubCategoria.php',
            'ModificarTurno.php',
            'ModificarUsuarios.php',
        ];

        foreach ($modificarFiles as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // Debe leer de $_REQUEST
            $this->assertStringContainsString(
                '$_REQUEST',
                $content,
                "El archivo $file lee de \$_REQUEST"
            );
            
            // NO debe usar prepared statements
            $this->assertStringNotContainsString(
                '->prepare(',
                $content,
                "El archivo $file NO usa prepared statements (vulnerable actualmente)"
            );
        }
    }

    /**
     * Verificar que los archivos Grabar_* tienen SQL injection vía POST
     */
    public function test_grabar_files_have_sql_injection(): void
    {
        $grabarFiles = [
            'GrabarProducto.php',
            'GrabarProveedor.php',
            'GrabarFactura.php',
            'GrabarFacturaProveedor.php',
            'GrabarNotaCredito.php',
            'GrabarNotaVenta.php',
            'GrabarRetencion.php',
            'GrabarCuadre.php',
            'GrabarMovimientoInventarios.php',
            'GrabarBanco.php',
            'GrabarClienteFac.php',
            'GrabarTrasladoEntrada.php',
        ];

        foreach ($grabarFiles as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // Debe leer de $_POST
            $this->assertStringContainsString(
                '$_POST',
                $content,
                "El archivo $file lee de \$_POST"
            );
            
            // NO debe usar prepared statements
            $this->assertStringNotContainsString(
                '->prepare(',
                $content,
                "El archivo $file NO usa prepared statements (vulnerable actualmente)"
            );
        }
    }

    /**
     * Verificar que validarUsuario.php tiene SQL injection en el login
     */
    public function test_validar_usuario_has_sql_injection_in_login(): void
    {
        $path = TIENDA_PHP . '/validarUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: validarUsuario.php");
            return;
        }

        $content = file_get_contents($path);
        
        // Debe concatenar usuario y password directamente en SQL
        $this->assertStringContainsString(
            "' . $_usuario . '",
            $content,
            "El login concatena \$_usuario directamente en SQL"
        );
        
        $this->assertStringContainsString(
            "' . $_clave . '",
            $content,
            "El login concatena \$_clave directamente en SQL"
        );
    }

    /**
     * Verificar que verificaDatosUsuario.php tiene SQL injection
     */
    public function test_verifica_datos_usuario_has_sql_injection(): void
    {
        $path = TIENDA_PHP . '/verificaDatosUsuario.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado: verificaDatosUsuario.php");
            return;
        }

        $content = file_get_contents($path);
        
        $this->assertStringContainsString(
            '$_POST["Usuario"]',
            $content,
            "verificaDatosUsuario.php lee \$_POST['Usuario']"
        );
        
        $this->assertStringNotContainsString(
            '->prepare(',
            $content,
            "verificaDatosUsuario.php NO usa prepared statements"
        );
    }

    /**
     * VERIFICACIÓN GLOBAL: Ningún archivo del proyecto usa prepared statements
     */
    public function test_no_files_use_prepared_statements(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithPrepared = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            if (usesPreparedStatements($content)) {
                $filesWithPrepared[] = basename($file);
            }
        }

        // Con el código actual, NINGÚN archivo debe usar prepared statements
        // (esto validamos que el sistema es vulnerable globalmente)
        $this->assertEmpty(
            $filesWithPrepared,
            "Archivos que SÍ usan prepared statements (inesperado en código vulnerable): " . implode(', ', $filesWithPrepared)
        );
    }

    /**
     * VERIFICACIÓN GLOBAL: Ningún archivo usa htmlspecialchars
     */
    public function test_no_files_use_htmlspecialchars(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithEscaping = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            if (usesHtmlspecialchars($content)) {
                $filesWithEscaping[] = basename($file);
            }
        }

        // Con el código actual, NINGÚN archivo debe usar htmlspecialchars
        $this->assertEmpty(
            $filesWithEscaping,
            "Archivos que SÍ usan htmlspecialchars (inesperado en código vulnerable): " . implode(', ', $filesWithEscaping)
        );
    }
}
