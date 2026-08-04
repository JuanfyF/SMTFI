<?php
declare(strict_types=1);

namespace Tests\Unit\Security;

use PHPUnit\Framework\TestCase;

/**
 * DEPRECATED: Pre-fix baseline test. These tests document the OLD vulnerable behavior and are expected to FAIL after security fixes.
 *
 * Tests Pre-Fix: Cross-Site Scripting (XSS)
 * 
 * Documenta las vulnerabilidades de XSS actuales.
 *
 * @group deprecated
 */
class XssTest extends TestCase
{
    /**
     * Verificar que los archivos de retorno de datos NO usan htmlspecialchars
     */
    public function test_return_data_files_do_not_escape_output(): void
    {
        $returnFiles = [
            'retornaDatosCliente.php',
            'retornaDatosProductos.php',
            'retornaDatosProveedor.php',
            'retornaDatosProveedor2.php',
            'retornaDatosProductoAjax.php',
            'retornaDatosProductoCoAjax.php',
            'retornaDatosProductoNVAjax.php',
            'RetornaDatosProducto.php',
            'RetornaDatosProductoCompra.php',
            'retornaDatosCuentasContables.php',
            'retornaDatosContabVentas.php',
            'retornaFacturasProveedores.php',
            'verificaDatosUsuario.php',
            'verificaEstudiante.php',
        ];

        foreach ($returnFiles as $file) {
            $path = TIENDA_PHP . '/' . $file;
            if (!file_exists($path)) {
                $this->markTestSkipped("Archivo no encontrado: $file");
                continue;
            }

            $content = file_get_contents($path);
            
            // NO debe usar htmlspecialchars (comportamiento actual vulnerable)
            $this->assertStringNotContainsString(
                'htmlspecialchars(',
                $content,
                "El archivo $file NO usa htmlspecialchars (vulnerable a XSS actualmente)"
            );
        }
    }

    /**
     * Verificar que los archivos popup_* NO escapan output
     */
    public function test_popup_files_do_not_escape_output(): void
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
            
            $this->assertStringNotContainsString(
                'htmlspecialchars(',
                $content,
                "El archivo $file NO usa htmlspecialchars (vulnerable a XSS)"
            );
        }
    }

    /**
     * Verificar que headmsg.php no escapa datos de sesión/BD
     */
    public function test_headmsg_does_not_escape_output(): void
    {
        $path = TIENDA_PHP . '/headmsg.php';
        if (!file_exists($path)) {
            $this->markTestSkipped("Archivo no encontrado");
            return;
        }

        $content = file_get_contents($path);
        
        $this->assertStringNotContainsString(
            'htmlspecialchars(',
            $content,
            "headmsg.php NO usa htmlspecialchars para datos de sesión/BD"
        );
    }

    /**
     * VERIFICACIÓN GLOBAL: Ningún archivo PHP usa htmlspecialchars en output
     */
    public function test_no_files_use_htmlspecialchars_globally(): void
    {
        $phpFiles = glob(TIENDA_PHP . '/*.php');
        $filesWithEscaping = [];

        foreach ($phpFiles as $file) {
            $content = file_get_contents($file);
            if (strpos($content, 'htmlspecialchars(') !== false) {
                $filesWithEscaping[] = basename($file);
            }
        }

        $this->assertEmpty(
            $filesWithEscaping,
            "Archivos que SÍ usan htmlspecialchars (inesperado en código vulnerable): " 
            . implode(', ', $filesWithEscaping)
        );
    }
}
