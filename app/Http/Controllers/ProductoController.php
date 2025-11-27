<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto; // Importamos el Modelo Producto

class ProductoController extends Controller
{
    public function index()
    {
        // Usamos Eloquent para obtener TODOS los registros de la tabla productos
        $productos = Producto::all();

        // Retornamos la vista 'productos' y le pasamos los datos
        return view('productos', compact('productos'));
    }
}
