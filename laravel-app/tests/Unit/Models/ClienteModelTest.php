<?php

namespace Tests\Unit\Models;

use App\Models\Cliente;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class ClienteModelTest extends TestCase
{
    private Cliente $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cliente = new Cliente();
    }

    public function test_table_name_is_clientes(): void
    {
        $this->assertEquals('clientes', $this->cliente->getTable());
    }

    public function test_primary_key_is_IdCliente(): void
    {
        $this->assertEquals('IdCliente', $this->cliente->getKeyName());
    }

    public function test_incrementing_is_true(): void
    {
        $reflection = new ReflectionClass($this->cliente);
        $prop = $reflection->getProperty('incrementing');
        $prop->setAccessible(true);

        $this->assertTrue($prop->getValue($this->cliente));
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->cliente->timestamps);
    }

    public function test_fillable_contains_expected_fields(): void
    {
        $expected = [
            'IdTipoDocumento',
            'CedulaRUC',
            'Apellidos',
            'Nombres',
            'NombreComercial',
            'FechaNacimiento',
            'Telefonos',
            'Direccion',
            'Ciudad',
            'Pais',
            'Email',
            'Estado',
            'aud_usuario_proc',
        ];

        $this->assertEquals($expected, $this->cliente->getFillable());
    }
}
