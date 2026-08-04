<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;
use App\Models\Usuario;

class CatalogoTest extends TestCase
{
    public function test_catalogos_index_route_exists(): void
    {
        $this->assertTrue(Route::has('catalogos.index'));

        $route = Route::getRoutes()->match(
            \Illuminate\Http\Request::create('/catalogos', 'GET')
        );
        $this->assertNotNull($route);
        $this->assertEquals('catalogos.index', $route->getName());
    }

    public function test_catalogos_index_requires_auth(): void
    {
        $this->get('/catalogos')->assertRedirect();
    }

    public function test_catalogos_index_returns_200_when_authenticated(): void
    {
        $user = Usuario::firstOrFail();
        $this->actingAs($user)->get('/catalogos')->assertStatus(200);
    }

    public function test_catalogos_displays_view(): void
    {
        $user = Usuario::firstOrFail();
        $this->actingAs($user)->get('/catalogos')->assertSee('Catálogo');
    }
}
