<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('producto')->latest()->get();
        return response()->json($ventas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'cantidad'    => 'required|integer|min:1',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->cantidad > $producto->stock) {
            return response()->json([
                'message' => 'Stock insuficiente. Disponible: ' . $producto->stock,
            ], 422);
        }

        $producto->decrement('stock', $request->cantidad);

        $venta = Venta::create([
            'producto_id' => $producto->id,
            'cantidad'    => $request->cantidad,
            'total'       => $producto->precio * $request->cantidad,
        ]);

        return response()->json($venta->load('producto'), 201);
    }
}
