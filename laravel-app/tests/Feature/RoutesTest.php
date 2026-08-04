<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;

class RoutesTest extends TestCase
{
    public function test_login_route_exists(): void
    {
        $this->assertTrue(Route::has('login'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/login', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('login', $route->getName());
    }

    public function test_logout_route_exists(): void
    {
        $this->assertTrue(Route::has('logout'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/logout', 'POST')
        );
        $this->assertNotNull($route);
        $this->assertEquals('logout', $route->getName());
    }

    public function test_dashboard_route_exists(): void
    {
        $this->assertTrue(Route::has('dashboard'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/dashboard', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('dashboard', $route->getName());
    }

    public function test_clientes_resource_routes_exist(): void
    {
        $expectedRoutes = [
            'clientes.index'   => ['GET',    '/clientes'],
            'clientes.create'  => ['GET',    '/clientes/create'],
            'clientes.store'   => ['POST',   '/clientes'],
            'clientes.edit'    => ['GET',    '/clientes/1/edit'],
            'clientes.update'  => ['PUT',    '/clientes/1'],
            'clientes.destroy' => ['DELETE', '/clientes/1'],
        ];

        foreach ($expectedRoutes as $name => $definition) {
            [$method, $uri] = $definition;
            $this->assertTrue(
                Route::has($name),
                "Route '{$name}' should exist"
            );

            $route = Route::getRoutes()->match(
                \Illuminate\Http\Request::create($uri, $method)
            );
            $this->assertNotNull($route, "Route for {$method} {$uri} should be matchable");
        }
    }

    public function test_productos_resource_routes_exist(): void
    {
        $expectedRoutes = [
            'productos.index'   => ['GET',    '/productos'],
            'productos.create'  => ['GET',    '/productos/create'],
            'productos.store'   => ['POST',   '/productos'],
            'productos.edit'    => ['GET',    '/productos/1/edit'],
            'productos.update'  => ['PUT',    '/productos/1'],
            'productos.destroy' => ['DELETE', '/productos/1'],
        ];

        foreach ($expectedRoutes as $name => $definition) {
            [$method, $uri] = $definition;
            $this->assertTrue(
                Route::has($name),
                "Route '{$name}' should exist"
            );

            $route = Route::getRoutes()->match(
                \Illuminate\Http\Request::create($uri, $method)
            );
            $this->assertNotNull($route, "Route for {$method} {$uri} should be matchable");
        }
    }

    public function test_facturacion_routes_exist(): void
    {
        $expectedRoutes = [
            'facturacion.index'             => ['GET',  '/facturacion'],
            'facturacion.create'            => ['GET',  '/facturacion/create'],
            'facturacion.store'             => ['POST', '/facturacion'],
            'facturacion.show'              => ['GET',  '/facturacion/1'],
            'facturacion.buscar.cliente'    => ['GET',  '/facturacion/buscar/cliente'],
            'facturacion.buscar.producto'   => ['GET',  '/facturacion/buscar/producto'],
        ];

        foreach ($expectedRoutes as $name => $definition) {
            [$method, $uri] = $definition;
            $this->assertTrue(
                Route::has($name),
                "Route '{$name}' should exist"
            );

            $route = Route::getRoutes()->match(
                \Illuminate\Http\Request::create($uri, $method)
            );
            $this->assertNotNull($route, "Route for {$method} {$uri} should be matchable");
        }
    }

    public function test_reportes_routes_exist(): void
    {
        $expectedRoutes = [
            'reportes.ventas_fecha'          => '/reportes/ventas-por-fecha',
            'reportes.ventas_cliente'        => '/reportes/ventas-por-cliente',
            'reportes.productos_vendidos'    => '/reportes/productos-mas-vendidos',
            'reportes.inventario'            => '/reportes/inventario-actual',
            'reportes.estado_cuenta'         => '/reportes/estado-cuenta',
        ];

        foreach ($expectedRoutes as $name => $uri) {
            $this->assertTrue(
                Route::has($name),
                "Route '{$name}' should exist"
            );

            $route = Route::getRoutes()->match(
                \Illuminate\Http\Request::create($uri, 'GET')
            );
            $this->assertNotNull($route, "Route for GET {$uri} should be matchable");
            $this->assertEquals($name, $route->getName());
        }
    }

    public function test_retenciones_routes_exist(): void
    {
        $this->assertTrue(Route::has('retenciones.index'));
        $this->assertTrue(Route::has('retenciones.show'));
    }

    public function test_cajas_routes_exist(): void
    {
        $this->assertTrue(Route::has('cajas.index'));
        $this->assertTrue(Route::has('cajas.show'));
        $this->assertTrue(Route::has('cajas.asignaciones'));
        $this->assertTrue(Route::has('cajas.cuadre'));
    }

    public function test_notas_venta_routes_exist(): void
    {
        $this->assertTrue(Route::has('notas-venta.index'));
        $this->assertTrue(Route::has('notas-venta.show'));
    }
}
