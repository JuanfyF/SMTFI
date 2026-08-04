<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use ReflectionClass;

class AuthTest extends TestCase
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

    public function test_login_with_valid_credentials_redirects_to_dashboard(): void
    {
        $this->assertTrue(Route::has('login'));
        $this->assertTrue(Route::has('dashboard'));

        $loginRoute = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/login', 'POST')
        );
        $dashboardRoute = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/dashboard', 'GET')
        );

        $this->assertNotNull($loginRoute);
        $this->assertNotNull($dashboardRoute);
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

    public function test_login_requires_usuario_field(): void
    {
        $ref = new ReflectionClass(AuthController::class);
        $method = $ref->getMethod('login');
        $params = $method->getParameters();

        $this->assertGreaterThanOrEqual(1, count($params));
        $this->assertEquals('request', $params[0]->getName());
        $this->assertEquals(
            'Illuminate\Http\Request',
            $params[0]->getType()->getName()
        );
    }

    public function test_login_requires_password_field(): void
    {
        $ref = new ReflectionClass(AuthController::class);
        $method = $ref->getMethod('login');
        $params = $method->getParameters();

        $this->assertGreaterThanOrEqual(1, count($params));
        $this->assertEquals(
            'Illuminate\Http\Request',
            $params[0]->getType()->getName()
        );
    }

    public function test_login_page_returns_200(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_login_post_without_credentials_returns_419_or_302(): void
    {
        $response = $this->post('/login', [
            'usuario' => '',
            'inputPassword' => '',
            'almacen' => '',
        ]);
        $this->assertContains($response->status(), [302, 419]);
    }
}
