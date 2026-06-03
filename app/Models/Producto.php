<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'imagen',
        'categoria_id'
    ];

    /**
     * Relación: Un producto pertenece a una categoría.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Scope para buscar por nombre o descripción.
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where('nombre', 'LIKE', "%{$termino}%")
                     ->orWhere('descripcion', 'LIKE', "%{$termino}%");
    }

    /**
     * Scope para filtrar por categoría.
     */
    public function scopeDeCategoria($query, $categoriaId)
    {
        return $query->when(
            $categoriaId,
            fn ($q) => $q->where('categoria_id', $categoriaId)
        );
    }

    /**
     * Scope para filtrar por rango de precios.
     */
    public function scopeRangoPrecio($query, $min = null, $max = null)
    {
        return $query->when(
                $min,
                fn ($q) => $q->where('precio', '>=', $min)
            )
            ->when(
                $max,
                fn ($q) => $q->where('precio', '<=', $max)
            );
    }
}