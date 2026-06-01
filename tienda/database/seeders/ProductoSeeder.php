<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            ['nombre' => 'Camisa Polo',           'precio' => 29.99, 'descripcion' => 'Camisa de algodón de alta calidad, perfecta para cualquier ocasión casual.', 'stock' => 100, 'categoria' => 'Ropa'],
            ['nombre' => 'Pantalones Jeans',       'precio' => 49.99, 'descripcion' => 'Pantalones de mezclilla duraderos y cómodos, ideales para el uso diario.',   'stock' => 50,  'categoria' => 'Ropa'],
            ['nombre' => 'Zapatillas Deportivas',  'precio' => 79.99, 'descripcion' => 'Zapatillas ligeras y transpirables para actividades deportivas.',              'stock' => 30,  'categoria' => 'Calzado'],
            ['nombre' => 'Chaqueta de Cuero',      'precio' => 129.99,'descripcion' => 'Chaqueta de cuero genuino con estilo clásico y durabilidad excepcional.',     'stock' => 20,  'categoria' => 'Ropa'],
            ['nombre' => 'Mochila Escolar',        'precio' => 39.99, 'descripcion' => 'Mochila resistente con múltiples compartimentos, ideal para estudiantes.',     'stock' => 60,  'categoria' => 'Accesorios'],
            ['nombre' => 'Reloj Casual',           'precio' => 59.99, 'descripcion' => 'Reloj de diseño moderno con correa de cuero y resistencia al agua.',           'stock' => 40,  'categoria' => 'Accesorios'],
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }
    }
}
