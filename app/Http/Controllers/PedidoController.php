<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array'
        ]);

        // Calculamos el total
        $total = collect($request->items)->sum(function($item) {
            return $item['precio'] * $item['cantidad'];
        });

        $pedido = new Pedido();

        // CORRECCIÓN AQUÍ:
        // Si el usuario está logueado, usa su ID. Si no (es público), usa 1 por defecto.
        // Esto evita el error "Trying to get property of non-object"
        $pedido->user_id = $request->user() ? $request->user()->id : 1;
        
        $pedido->total = $total;
        $pedido->items = json_encode($request->items);
        $pedido->save();

        return response()->json(['message' => 'Pedido guardado con éxito']);
    }
}