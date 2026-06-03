<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Resources\CategoriaResource; // Importación necesaria
use App\Http\Resources\ProductoResource; // Importación necesaria
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Retorna categorías con sus productos precargados [cite: 69-73]
        return CategoriaResource::collection(Categoria::with('productos')->get());
    }

    /**
     * Display the specified resource (productos de una categoría).
     */
    public function productos(Categoria $categoria)
    {
        // Filtra los productos de una categoría específica [cite: 75-79]
        return ProductoResource::collection(
            $categoria->productos()->with('categoria')->get()
        );
    }

    // ... (puedes mantener store, update, destroy si los necesitas)
}