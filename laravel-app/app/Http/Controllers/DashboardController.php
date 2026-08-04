<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Referencia;
use App\Models\Movta;
use App\Models\Usuario;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'clientes' => Cliente::count(),
            'productos' => Referencia::count(),
            'movimientos' => Movta::count(),
            'usuarios' => Usuario::count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
