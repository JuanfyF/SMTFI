<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\Retencion;
use App\Models\PorcentajeRetencionFuente;
use App\Models\PorcentajeRetencionIva;
use App\Http\Controllers\RetencionController;
use ReflectionClass;

class RetencionTest extends TestCase
{
    private Retencion $retencion;

    protected function setUp(): void
    {
        parent::setUp();
        $this->retencion = new Retencion();
    }

    public function test_table_name_is_retenciones(): void
    {
        $this->assertEquals('retenciones', $this->retencion->getTable());
    }

    public function test_primary_key_is_IdRetencion(): void
    {
        $this->assertEquals('IdRetencion', $this->retencion->getKeyName());
    }

    public function test_incrementing_is_true(): void
    {
        $reflection = new ReflectionClass($this->retencion);
        $prop = $reflection->getProperty('incrementing');
        $prop->setAccessible(true);
        $this->assertTrue($prop->getValue($this->retencion));
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->retencion->timestamps);
    }

    public function test_fillable_contains_expected_fields(): void
    {
        $expected = [
            'IdFacturaProveedor', 'NumeroCompletoFactura', 'SecSRI', 'SubTotal', 'Iva',
            'IdPorcentajeRetencionFuente', 'ValorRetenidoFuente',
            'IdPorcentajeRetencionIva', 'ValorRetenidoIva',
            'Total', 'FechaRetencion', 'Estado', 'aud_fecha_proc', 'aud_usuario_proc',
        ];
        $this->assertEquals($expected, $this->retencion->getFillable());
    }

    public function test_has_factura_proveedor_relationship(): void
    {
        $this->assertTrue(method_exists($this->retencion, 'facturaProveedor'));
    }

    public function test_has_porcentaje_fuente_relationship(): void
    {
        $this->assertTrue(method_exists($this->retencion, 'porcentajeFuente'));
    }

    public function test_has_porcentaje_iva_relationship(): void
    {
        $this->assertTrue(method_exists($this->retencion, 'porcentajeIva'));
    }

    public function test_controller_has_index_method(): void
    {
        $controller = new RetencionController();
        $this->assertTrue(method_exists($controller, 'index'));
    }

    public function test_controller_has_show_method(): void
    {
        $controller = new RetencionController();
        $this->assertTrue(method_exists($controller, 'show'));
    }

    public function test_porcentaje_retencion_fuente_model_exists(): void
    {
        $model = new PorcentajeRetencionFuente();
        $this->assertEquals('porcentajesretencionesfuente', $model->getTable());
        $this->assertEquals('IdPorcentajeRetencionFuente', $model->getKeyName());
    }

    public function test_porcentaje_retencion_iva_model_exists(): void
    {
        $model = new PorcentajeRetencionIva();
        $this->assertEquals('porcentajesretencionesiva', $model->getTable());
        $this->assertEquals('IdPorcentajeRetencionIva', $model->getKeyName());
    }
}
