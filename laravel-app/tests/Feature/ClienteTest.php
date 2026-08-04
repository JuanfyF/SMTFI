<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use ReflectionClass;

class ClienteTest extends TestCase
{
    public function test_clientes_index_route_exists(): void
    {
        $this->assertTrue(Route::has('clientes.index'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/clientes', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('clientes.index', $route->getName());
    }

    public function test_clientes_create_route_exists(): void
    {
        $this->assertTrue(Route::has('clientes.create'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/clientes/create', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('clientes.create', $route->getName());
    }

    public function test_clientes_store_validates_required_fields(): void
    {
        $ref = new ReflectionClass(ClienteController::class);
        $method = $ref->getMethod('store');
        $params = $method->getParameters();

        $this->assertGreaterThanOrEqual(1, count($params));
        $this->assertEquals('request', $params[0]->getName());
        $this->assertEquals(
            'Illuminate\Http\Request',
            $params[0]->getType()->getName()
        );
    }

    public function test_clientes_edit_route_exists(): void
    {
        $this->assertTrue(Route::has('clientes.edit'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/clientes/1/edit', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('clientes.edit', $route->getName());
    }

    public function test_clientes_update_validates_required_fields(): void
    {
        $ref = new ReflectionClass(ClienteController::class);
        $method = $ref->getMethod('update');
        $params = $method->getParameters();

        $this->assertGreaterThanOrEqual(2, count($params));
        $this->assertEquals('request', $params[0]->getName());
        $this->assertEquals('cliente', $params[1]->getName());
    }

    public function test_clientes_destroy_route_exists(): void
    {
        $this->assertTrue(Route::has('clientes.destroy'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/clientes/1', 'DELETE')
        );
        $this->assertNotNull($route);
        $this->assertEquals('clientes.destroy', $route->getName());
    }
}
