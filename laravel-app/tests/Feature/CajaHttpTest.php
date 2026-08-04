<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Usuario;
use App\Models\Caja;
use App\Models\ControlCaja;

class CajaHttpTest extends TestCase
{
    private Usuario $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = Usuario::firstOrFail();
    }

    public function test_index_requires_auth(): void
    {
        $this->get('/cajas')->assertRedirect();
    }

    public function test_index_returns_200_when_authenticated(): void
    {
        $this->actingAs($this->user)->get('/cajas')->assertStatus(200);
    }

    public function test_index_displays_cajas_view(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas')
            ->assertSee('Cajas');
    }

    public function test_show_requires_auth(): void
    {
        $caja = Caja::first();
        if ($caja) {
            $this->get('/cajas/' . $caja->IdCaja)->assertRedirect();
        }
    }

    public function test_show_returns_200_when_authenticated(): void
    {
        $caja = Caja::first();
        if ($caja) {
            $this->actingAs($this->user)
                ->get('/cajas/' . $caja->IdCaja)
                ->assertStatus(200);
        }
    }

    public function test_show_displays_caja_detail(): void
    {
        $caja = Caja::first();
        if ($caja) {
            $this->actingAs($this->user)
                ->get('/cajas/' . $caja->IdCaja)
                ->assertSee($caja->DescripcionCaja)
                ->assertSee('Almacén');
        }
    }

    public function test_show_returns_404_for_nonexistent(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/999999')
            ->assertStatus(404);
    }

    public function test_asignaciones_requires_auth(): void
    {
        $this->get('/cajas/asignaciones/lista')->assertRedirect();
    }

    public function test_asignaciones_returns_200_when_authenticated(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/asignaciones/lista')
            ->assertStatus(200);
    }

    public function test_asignaciones_displays_view(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/asignaciones/lista')
            ->assertSee('Asignaciones');
    }

    public function test_asignaciones_with_buscar_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/asignaciones/lista?buscar=TEST')
            ->assertStatus(200);
    }

    public function test_asignaciones_with_estado_filter(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/asignaciones/lista?estado=A')
            ->assertStatus(200);
    }

    public function test_cuadre_requires_auth(): void
    {
        $asignacion = ControlCaja::first();
        if ($asignacion) {
            $this->get('/cajas/cuadre/' . $asignacion->IdAsignacion)->assertRedirect();
        }
    }

    public function test_cuadre_returns_200_when_authenticated(): void
    {
        $asignacion = ControlCaja::first();
        if ($asignacion) {
            $this->actingAs($this->user)
                ->get('/cajas/cuadre/' . $asignacion->IdAsignacion)
                ->assertStatus(200);
        }
    }

    public function test_cuadre_displays_view(): void
    {
        $asignacion = ControlCaja::first();
        if ($asignacion) {
            $this->actingAs($this->user)
                ->get('/cajas/cuadre/' . $asignacion->IdAsignacion)
                ->assertSee('Cuadre');
        }
    }

    public function test_cuadre_returns_404_for_nonexistent(): void
    {
        $this->actingAs($this->user)
            ->get('/cajas/cuadre/999999')
            ->assertStatus(404);
    }
}
