<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Usuario;
use App\Models\NotaVenta;

class NotaVentaHttpTest extends TestCase
{
    private Usuario $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = Usuario::firstOrFail();
    }

    public function test_index_requires_auth(): void
    {
        $this->get('/notas-venta')->assertRedirect();
    }

    public function test_index_returns_200_when_authenticated(): void
    {
        $this->actingAs($this->user)->get('/notas-venta')->assertStatus(200);
    }

    public function test_index_displays_notas_venta_view(): void
    {
        $this->actingAs($this->user)
            ->get('/notas-venta')
            ->assertSee('Notas de Venta');
    }

    public function test_index_with_buscar_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/notas-venta?buscar=CLIENTE')
            ->assertStatus(200);
    }

    public function test_index_with_date_range_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/notas-venta?fecha_inicio=2024-01-01&fecha_fin=2024-12-31')
            ->assertStatus(200);
    }

    public function test_show_requires_auth(): void
    {
        $nota = NotaVenta::first();
        if (!$nota) {
            $this->markTestSkipped('No notas de venta in database');
        }
        $this->get('/notas-venta/' . $nota->IdNotaVenta)->assertRedirect();
    }

    public function test_show_returns_200_when_authenticated(): void
    {
        $nota = NotaVenta::first();
        if (!$nota) {
            $this->markTestSkipped('No notas de venta in database');
        }
        $this->actingAs($this->user)
            ->get('/notas-venta/' . $nota->IdNotaVenta)
            ->assertStatus(200);
    }

    public function test_show_displays_nota_detail(): void
    {
        $nota = NotaVenta::first();
        if (!$nota) {
            $this->markTestSkipped('No notas de venta in database');
        }
        $this->actingAs($this->user)
            ->get('/notas-venta/' . $nota->IdNotaVenta)
            ->assertSee('Detalle de Nota de Venta');
    }

    public function test_show_returns_404_for_nonexistent(): void
    {
        $this->actingAs($this->user)
            ->get('/notas-venta/999999')
            ->assertStatus(404);
    }

    public function test_index_route_is_accessible(): void
    {
        $response = $this->actingAs($this->user)->get('/notas-venta');
        $response->assertSuccessful();
        $this->assertNotEmpty($response->getContent());
    }
}
