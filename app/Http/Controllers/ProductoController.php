<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(){

        $productos = Producto::all();

        // Con el comando compact le enviamos el valor o variable a traves de la vista
        return view('productos.index', compact('productos'));
    }
}
