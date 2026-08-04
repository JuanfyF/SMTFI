<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Usuario;
use App\Models\Retencion;

class RetencionHttpTest extends TestCase
{
    private Usuario $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = Usuario::firstOrFail();
    }

    public function test_index_requires_auth(): void
    {
        $this->get('/retenciones')->assertRedirect();
    }

    public function test_index_returns_200_when_authenticated(): void
    {
        $this->actingAs($this->user)->get('/retenciones')->assertStatus(200);
    }

    public function test_index_displays_retenciones_view(): void
    {
        $this->actingAs($this->user)
            ->get('/retenciones')
            ->assertSee('Retenciones');
    }

    public function test_index_with_buscar_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/retenciones?buscar=TEST')
            ->assertStatus(200);
    }

    public function test_index_with_estado_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/retenciones?estado=A')
            ->assertStatus(200);
    }

    public function test_index_with_date_range_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/retenciones?fecha_inicio=2024-01-01&fecha_fin=2024-12-31')
            ->assertStatus(200);
    }

    public function test_show_requires_auth(): void
    {
        $retencion = Retencion::first();
        if (!$retencion) {
            $this->markTestSkipped('No retenciones in database');
        }
        $this->get('/retenciones/' . $retencion->IdRetencion)->assertRedirect();
    }

    public function test_show_returns_200_when_authenticated(): void
    {
        $retencion = Retencion::first();
        if (!$retencion) {
            $this->markTestSkipped('No retenciones in database');
        }
        $this->actingAs($this->user)
            ->get('/retenciones/' . $retencion->IdRetencion)
            ->assertStatus(200);
    }

    public function test_show_displays_retencion_detail(): void
    {
        $retencion = Retencion::first();
        if (!$retencion) {
            $this->markTestSkipped('No retenciones in database');
        }
        $this->actingAs($this->user)
            ->get('/retenciones/' . $retencion->IdRetencion)
            ->assertSee('Detalle de Retención');
    }

    public function test_show_returns_404_for_nonexistent(): void
    {
        $this->actingAs($this->user)
            ->get('/retenciones/999999')
            ->assertStatus(404);
    }

    public function test_index_route_is_accessible(): void
    {
        $response = $this->actingAs($this->user)->get('/retenciones');
        $response->assertSuccessful();
        $this->assertNotEmpty($response->getContent());
    }
}
