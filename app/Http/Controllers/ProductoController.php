<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /*Muestra el listado de productos y calcula su precio promedio.*/
    public function index()
    {
        // Array de productos
        // Catálogo de productos disponible
        $productos = [
            [
                'nombre' => 'Laptop HP',
                'precio' => 4500.00,
                'categoria' => 'Electrónica'
            ],
            [
                'nombre' => 'Mouse Logitech',
                'precio' => 120.50,
                'categoria' => 'Accesorios'
            ],
            [
                'nombre' => 'Teclado Redragon',
                'precio' => 250.99,
                'categoria' => 'Accesorios'
            ],
            [
                'nombre' => 'Monitor Samsung',
                'precio' => 1800.75,
                'categoria' => 'Pantallas'
            ],
            [
                'nombre' => 'Impresora Epson',
                'precio' => 950.30,
                'categoria' => 'Oficina'
            ]
        ];

        // Calcular promedio
        $suma = 0;

        // Recorrer todos los productos y sumar sus precios
        foreach ($productos as $producto) {
            $suma += $producto['precio'];
        }

        // Calcular el precio promedio de los productos
        $precioPromedio = $suma / count($productos);

        // Enviar datos a la vista
        return view('productos', compact('productos', 'precioPromedio'));
    }
}
