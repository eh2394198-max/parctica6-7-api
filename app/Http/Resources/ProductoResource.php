<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array 
    {
        return [
            'id'          => $this->id,
            'nombre'      => $this->nombre,
            'descripcion' => $this->descripcion,
            'precio'      => $this->precio,
            'stock'       => $this->stock,
            'imagen_url'  => $this->imagen ? asset('storage/' . $this->imagen) : null,
            
            // Nueva línea para la relación: incluimos la categoría solo si fue cargada 
            'categoria'   => new CategoriaResource($this->whenLoaded('categoria')),
            
            'created_at'  => $this->created_at,
        ];
    }
}