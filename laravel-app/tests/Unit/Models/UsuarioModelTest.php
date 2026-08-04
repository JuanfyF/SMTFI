<?php

namespace Tests\Unit\Models;

use App\Models\Usuario;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class UsuarioModelTest extends TestCase
{
    private Usuario $usuario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->usuario = new Usuario();
    }

    public function test_table_name_is_admusuarios(): void
    {
        $this->assertEquals('admusuarios', $this->usuario->getTable());
    }

    public function test_primary_key_is_IdUsuario(): void
    {
        $this->assertEquals('IdUsuario', $this->usuario->getKeyName());
    }

    public function test_incrementing_is_true(): void
    {
        $reflection = new ReflectionClass($this->usuario);
        $prop = $reflection->getProperty('incrementing');
        $prop->setAccessible(true);

        $this->assertTrue($prop->getValue($this->usuario));
    }

    public function test_key_type_is_int(): void
    {
        $reflection = new ReflectionClass($this->usuario);
        $prop = $reflection->getProperty('keyType');
        $prop->setAccessible(true);

        $this->assertEquals('int', $prop->getValue($this->usuario));
    }

    public function test_timestamps_are_disabled(): void
    {
        $this->assertFalse($this->usuario->timestamps);
    }

    public function test_fillable_contains_expected_fields(): void
    {
        $expected = [
            'UserName',
            'CedulaUsuario',
            'NombresUsuario',
            'ApellidosUsuario',
            'EmailUsuario',
            'IdArea',
            'IdTipoUsuario',
            'Telefonos',
            'Direccion',
            'FechaNacimiento',
            'LugarNacimiento',
            'EstadoUsuario',
        ];

        $this->assertEquals($expected, $this->usuario->getFillable());
    }

    public function test_hidden_contains_password(): void
    {
        $this->assertContains('Password', $this->usuario->getHidden());
    }

    public function test_tipo_usuario_relationship_exists(): void
    {
        $reflection = new ReflectionClass($this->usuario);
        $method = $reflection->getMethod('tipoUsuario');

        $this->assertTrue($method->isPublic());
    }
}
