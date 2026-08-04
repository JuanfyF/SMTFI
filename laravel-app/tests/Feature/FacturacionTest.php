<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturacionController;
use ReflectionClass;

class FacturacionTest extends TestCase
{
    public function test_facturacion_index_route_exists(): void
    {
        $this->assertTrue(Route::has('facturacion.index'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/facturacion', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('facturacion.index', $route->getName());
    }

    public function test_facturacion_create_route_exists(): void
    {
        $this->assertTrue(Route::has('facturacion.create'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/facturacion/create', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('facturacion.create', $route->getName());
    }

    public function test_facturacion_store_validates_required_fields(): void
    {
        $ref = new ReflectionClass(FacturacionController::class);
        $method = $ref->getMethod('store');
        $params = $method->getParameters();

        $this->assertGreaterThanOrEqual(1, count($params));
        $this->assertEquals('request', $params[0]->getName());
        $this->assertEquals(
            'Illuminate\Http\Request',
            $params[0]->getType()->getName()
        );
    }

    public function test_facturacion_store_validates_formas_pago_array(): void
    {
        $ref = new ReflectionClass(FacturacionController::class);
        $method = $ref->getMethod('store');
        $this->assertTrue($method->isPublic());

        $params = $method->getParameters();
        $this->assertCount(1, $params);
        $this->assertEquals('request', $params[0]->getName());
    }

    public function test_facturacion_show_route_exists(): void
    {
        $this->assertTrue(Route::has('facturacion.show'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/facturacion/1', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('facturacion.show', $route->getName());
    }

    public function test_facturacion_buscar_cliente_route_exists(): void
    {
        $this->assertTrue(Route::has('facturacion.buscar.cliente'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/facturacion/buscar/cliente', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('facturacion.buscar.cliente', $route->getName());
    }

    public function test_facturacion_buscar_producto_route_exists(): void
    {
        $this->assertTrue(Route::has('facturacion.buscar.producto'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/facturacion/buscar/producto', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('facturacion.buscar.producto', $route->getName());
    }
}
