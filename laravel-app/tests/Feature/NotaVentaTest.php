<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\NotaVenta;
use App\Models\NotaVentaDetalle;
use App\Models\FacturaProveedor;
use App\Http\Controllers\NotaVentaController;
use ReflectionClass;

class NotaVentaTest extends TestCase
{
    private NotaVenta $notaVenta;
    private NotaVentaDetalle $notaVentaDetalle;
    private FacturaProveedor $facturaProveedor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notaVenta = new NotaVenta();
        $this->notaVentaDetalle = new NotaVentaDetalle();
        $this->facturaProveedor = new FacturaProveedor();
    }

    public function test_nota_venta_table_name(): void
    {
        $this->assertEquals('nv_cabecera', $this->notaVenta->getTable());
    }

    public function test_nota_venta_primary_key(): void
    {
        $this->assertEquals('IdNotaVenta', $this->notaVenta->getKeyName());
    }

    public function test_nota_venta_fillable(): void
    {
        $expected = ['IdAlmacen', 'IdCliente', 'Fecha', 'nv_cabeceracol', 'SecuencialSRI',
                      'Subtotal', 'Descuento', 'Subtotal2', 'Iva', 'Total'];
        $this->assertEquals($expected, $this->notaVenta->getFillable());
    }

    public function test_nota_venta_has_almacen_relationship(): void
    {
        $this->assertTrue(method_exists($this->notaVenta, 'almacen'));
    }

    public function test_nota_venta_has_cliente_relationship(): void
    {
        $this->assertTrue(method_exists($this->notaVenta, 'cliente'));
    }

    public function test_nota_venta_has_detalles_relationship(): void
    {
        $this->assertTrue(method_exists($this->notaVenta, 'detalles'));
    }

    public function test_nota_venta_detalle_table_name(): void
    {
        $this->assertEquals('nv_detalle', $this->notaVentaDetalle->getTable());
    }

    public function test_nota_venta_detalle_fillable(): void
    {
        $expected = ['IdNotaVenta', 'IdProducto', 'Cantidad', 'Precio', 'Descuento',
                      'Subtotal', 'Iva', 'TotalLinea'];
        $this->assertEquals($expected, $this->notaVentaDetalle->getFillable());
    }

    public function test_nota_venta_detalle_has_nota_venta_relationship(): void
    {
        $this->assertTrue(method_exists($this->notaVentaDetalle, 'notaVenta'));
    }

    public function test_nota_venta_detalle_has_producto_relationship(): void
    {
        $this->assertTrue(method_exists($this->notaVentaDetalle, 'producto'));
    }

    public function test_factura_proveedor_table_name(): void
    {
        $this->assertEquals('factprov', $this->facturaProveedor->getTable());
    }

    public function test_factura_proveedor_primary_key(): void
    {
        $this->assertEquals('IdFacturaProveedor', $this->facturaProveedor->getKeyName());
    }

    public function test_factura_proveedor_fillable(): void
    {
        $expected = ['IdFacturaProveedorSRI', 'Fecha', 'IdProveedor', 'SubTotal', 'Descuento',
                      'Iva', 'Total', 'IdFormaPago', 'IdAlmacen', 'IdBodega',
                      'EstadoFinancieroFactura', 'EstadoFactura', 'aud_usuario_proc', 'aud_fecha_proc',
                      'IdBanco', 'NumeroCuenta', 'Referencia'];
        $this->assertEquals($expected, $this->facturaProveedor->getFillable());
    }

    public function test_factura_proveedor_has_proveedor_relationship(): void
    {
        $this->assertTrue(method_exists($this->facturaProveedor, 'proveedor'));
    }

    public function test_factura_proveedor_has_retenciones_relationship(): void
    {
        $this->assertTrue(method_exists($this->facturaProveedor, 'retenciones'));
    }

    public function test_controller_has_index_method(): void
    {
        $controller = new NotaVentaController();
        $this->assertTrue(method_exists($controller, 'index'));
    }

    public function test_controller_has_show_method(): void
    {
        $controller = new NotaVentaController();
        $this->assertTrue(method_exists($controller, 'show'));
    }
}
