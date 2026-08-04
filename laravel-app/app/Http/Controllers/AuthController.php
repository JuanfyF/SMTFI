<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class AuthController extends Controller
{
    public function showLogin()
    {
        try {
            $almacenes = \DB::table('almacenes')->where('EstadoAlmacen', 'A')->get();
        } catch (\Exception $e) {
            $almacenes = collect();
        }
        return view('auth.login', compact('almacenes'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'inputPassword' => 'required|string',
            'almacen' => 'required|integer',
        ]);

        $usuario = Usuario::where('UserName', $request->usuario)->first();

        if (!$usuario || !password_verify($request->inputPassword, $usuario->Password)) {
            return back()->withErrors([
                'usuario' => 'Usuario o contraseña incorrectos.',
            ])->withInput(['usuario' => $request->usuario]);
        }

        Auth::login($usuario);

        $request->session()->put('idalmacen', $request->almacen);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
