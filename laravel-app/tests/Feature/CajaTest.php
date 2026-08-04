<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\Caja;
use App\Models\ControlCaja;
use App\Models\CuadreCaja;
use App\Http\Controllers\CajaController;
use ReflectionClass;

class CajaTest extends TestCase
{
    private Caja $caja;
    private ControlCaja $controlCaja;
    private CuadreCaja $cuadreCaja;

    protected function setUp(): void
    {
        parent::setUp();
        $this->caja = new Caja();
        $this->controlCaja = new ControlCaja();
        $this->cuadreCaja = new CuadreCaja();
    }

    public function test_caja_table_name(): void
    {
        $this->assertEquals('cajas', $this->caja->getTable());
    }

    public function test_caja_primary_key(): void
    {
        $this->assertEquals('IdCaja', $this->caja->getKeyName());
    }

    public function test_caja_fillable(): void
    {
        $expected = ['IdAlmacen', 'DescripcionCaja', 'EstadoCaja'];
        $this->assertEquals($expected, $this->caja->getFillable());
    }

    public function test_caja_has_almacen_relationship(): void
    {
        $this->assertTrue(method_exists($this->caja, 'almacen'));
    }

    public function test_control_caja_table_name(): void
    {
        $this->assertEquals('controlcaja', $this->controlCaja->getTable());
    }

    public function test_control_caja_primary_key(): void
    {
        $this->assertEquals('IdAsignacion', $this->controlCaja->getKeyName());
    }

    public function test_control_caja_fillable(): void
    {
        $expected = ['IdCaja', 'IdTurno', 'IdCajero', 'IdAlmacen', 'FechaAsignacion',
                      'Base', 'EstadoAsignacion', 'aud_fecha_proc', 'aud_usuario_proc'];
        $this->assertEquals($expected, $this->controlCaja->getFillable());
    }

    public function test_control_caja_has_caja_relationship(): void
    {
        $this->assertTrue(method_exists($this->controlCaja, 'caja'));
    }

    public function test_control_caja_has_almacen_relationship(): void
    {
        $this->assertTrue(method_exists($this->controlCaja, 'almacen'));
    }

    public function test_control_caja_has_cajero_relationship(): void
    {
        $this->assertTrue(method_exists($this->controlCaja, 'cajero'));
    }

    public function test_control_caja_has_cuadres_relationship(): void
    {
        $this->assertTrue(method_exists($this->controlCaja, 'cuadres'));
    }

    public function test_cuadre_caja_table_name(): void
    {
        $this->assertEquals('cuadrescaja', $this->cuadreCaja->getTable());
    }

    public function test_cuadre_caja_fillable(): void
    {
        $expected = ['IdAsignacion', 'IdTipoCuadre', 'CuadreFecha', 'CuadreValorEfectivo',
                      'CuadreCantidadCheques', 'CuadreValorCheques', 'CuadreCantidadTC', 'CuadreValorTC',
                      'CuadreCantidadCredito', 'CuadreValorCredito', 'CuadreCantidadOtros', 'CuadreValorOtros',
                      'CuadreCantNV', 'CuadreValorNV', 'CuadreCantNC', 'CuadreValorNC', 'Total',
                      'aud_usuario_proc', 'aud_fecha_proc'];
        $this->assertEquals($expected, $this->cuadreCaja->getFillable());
    }

    public function test_cuadre_caja_has_control_caja_relationship(): void
    {
        $this->assertTrue(method_exists($this->cuadreCaja, 'controlCaja'));
    }

    public function test_controller_has_index_method(): void
    {
        $controller = new CajaController();
        $this->assertTrue(method_exists($controller, 'index'));
    }

    public function test_controller_has_show_method(): void
    {
        $controller = new CajaController();
        $this->assertTrue(method_exists($controller, 'show'));
    }

    public function test_controller_has_asignaciones_method(): void
    {
        $controller = new CajaController();
        $this->assertTrue(method_exists($controller, 'asignaciones'));
    }

    public function test_controller_has_cuadre_method(): void
    {
        $controller = new CajaController();
        $this->assertTrue(method_exists($controller, 'cuadre'));
    }
}
