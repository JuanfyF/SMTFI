<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;

class InventarioTest extends TestCase
{
    public function test_inventario_index_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.index'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.index', $route->getName());
    }

    public function test_inventario_create_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.create'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario/create', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.create', $route->getName());
    }

    public function test_inventario_store_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.store'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario', 'POST')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.store', $route->getName());
    }

    public function test_inventario_show_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.show'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario/1', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.show', $route->getName());
    }

    public function test_inventario_transferencia_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.transferencia'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario/transferencia', 'POST')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.transferencia', $route->getName());
    }

    public function test_inventario_buscar_producto_route_exists(): void
    {
        $this->assertTrue(Route::has('inventario.buscarProducto'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/inventario/buscar/producto', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('inventario.buscarProducto', $route->getName());
    }
}
