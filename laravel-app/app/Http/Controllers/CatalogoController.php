<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        $marcas = \DB::table('marcas')->orderBy('DescripcionMarca')->paginate(20);
        $categorias = \DB::table('categorias')->orderBy('DescripcionCategoria')->paginate(20);
        $subcategorias = \DB::table('subcategorias')->orderBy('DescripcionSubCategoria')->paginate(20);

        return view('catalogos.index', compact('marcas', 'categorias', 'subcategorias'));
    }
}
