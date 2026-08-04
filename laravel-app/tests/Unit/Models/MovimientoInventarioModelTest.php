<?php

namespace Tests\Unit\Models;

use App\Models\MovimientoInventario;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class MovimientoInventarioModelTest extends TestCase
{
    private MovimientoInventario $movimiento;

    protected function setUp(): void
    {
        parent::setUp();
        $this->movimiento = new MovimientoInventario();
    }

    public function test_table_name_is_movimientosinventarios(): void
    {
        $this->assertEquals('movimientosinventarios', $this->movimiento->getTable());
    }

    public function test_primary_key_is_IdMovInventario(): void
    {
        $this->assertEquals('IdMovInventario', $this->movimiento->getKeyName());
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->movimiento->timestamps);
    }

    public function test_almacen_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->movimiento);
        $method = $reflection->getMethod('almacen');

        $this->assertTrue($method->isPublic());
    }

    public function test_detalles_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->movimiento);
        $method = $reflection->getMethod('detalles');

        $this->assertTrue($method->isPublic());
    }
}
