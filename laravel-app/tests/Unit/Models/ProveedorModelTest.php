<?php

namespace Tests\Unit\Models;

use App\Models\Proveedor;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class ProveedorModelTest extends TestCase
{
    private Proveedor $proveedor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->proveedor = new Proveedor();
    }

    public function test_table_name_is_proveedores(): void
    {
        $this->assertEquals('proveedores', $this->proveedor->getTable());
    }

    public function test_primary_key_is_IdProveedor(): void
    {
        $this->assertEquals('IdProveedor', $this->proveedor->getKeyName());
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->proveedor->timestamps);
    }

    public function test_fillable_contains_expected_fields(): void
    {
        $expected = [
            'RUC',
            'DescripcionProveedor',
            'Direccion',
            'IdCiudad',
            'Email',
            'Telefonos',
            'EstadoProveedor',
            'aud_usuario_proc',
        ];

        $this->assertEquals($expected, $this->proveedor->getFillable());
    }
}
