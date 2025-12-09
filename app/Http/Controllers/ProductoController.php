<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function store(Request $request)
    {
        Producto::create($request->all());
        return redirect()->back();
    }

    public function stockAlto()
    {
        $productos = Producto::where('stock', '>', 5)->get();
        return view('productos.stock_alto', compact('productos'));
    }
}
