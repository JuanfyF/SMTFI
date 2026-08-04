<?php

namespace Tests\Unit\Models;

use App\Models\Referencia;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class ReferenciaModelTest extends TestCase
{
    private Referencia $referencia;

    protected function setUp(): void
    {
        parent::setUp();
        $this->referencia = new Referencia();
    }

    public function test_table_name_is_referencias(): void
    {
        $this->assertEquals('referencias', $this->referencia->getTable());
    }

    public function test_primary_key_is_IdReferencia(): void
    {
        $this->assertEquals('IdReferencia', $this->referencia->getKeyName());
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->referencia->timestamps);
    }

    public function test_fillable_contains_expected_fields(): void
    {
        $expected = [
            'CodigoBarra',
            'DescripcionReferencia',
            'IdMarca',
            'IdEditorial',
            'AnioEdicion',
            'IdAutor',
            'IdCategoria',
            'IdSubCategoria',
            'IdProveedor',
            'Isbn',
            'IdNivel',
            'Costo1',
            'CostoPromedio',
            'UltimoCosto',
            'Descuento',
            'Pvp',
            'CargaIva',
            'pvpfinal',
            'IdUbicacion',
            'Stock',
            'Estado',
            'descripcionamplia',
        ];

        $this->assertEquals($expected, $this->referencia->getFillable());
    }

    public function test_marca_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->referencia);
        $method = $reflection->getMethod('marca');

        $this->assertTrue($method->isPublic());
    }

    public function test_categoria_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->referencia);
        $method = $reflection->getMethod('categoria');

        $this->assertTrue($method->isPublic());
    }

    public function test_subcategoria_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->referencia);
        $method = $reflection->getMethod('subCategoria');

        $this->assertTrue($method->isPublic());
    }

    public function test_proveedor_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->referencia);
        $method = $reflection->getMethod('proveedor');

        $this->assertTrue($method->isPublic());
    }

    public function test_editorial_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->referencia);
        $method = $reflection->getMethod('editorial');

        $this->assertTrue($method->isPublic());
    }
}
