<?php

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProveedorController;
use ReflectionClass;

class ProveedorTest extends TestCase
{
    public function test_proveedores_index_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.index'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.index', $route->getName());
    }

    public function test_proveedores_create_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.create'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores/create', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.create', $route->getName());
    }

    public function test_proveedores_store_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.store'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores', 'POST')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.store', $route->getName());
    }

    public function test_proveedores_edit_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.edit'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores/1/edit', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.edit', $route->getName());
    }

    public function test_proveedores_update_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.update'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores/1', 'PUT')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.update', $route->getName());
    }

    public function test_proveedores_destroy_route_exists(): void
    {
        $this->assertTrue(Route::has('proveedores.destroy'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores/1', 'DELETE')
        );
        $this->assertNotNull($route);
        $this->assertEquals('proveedores.destroy', $route->getName());
    }

    public function test_proveedores_index_uses_correct_controller(): void
    {
        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/proveedores', 'GET')
        );
        $this->assertNotNull($route);

        $action = $route->getAction();
        $this->assertArrayHasKey('controller', $action);
        $this->assertStringContainsString(
            ProveedorController::class,
            $action['controller']
        );
    }
}
