<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // Importamos el tipo de relación

class Categoria extends Model
{
    use HasFactory;

    // Permitimos los campos que se pueden llenar masivamente
    protected $fillable = ['nombre', 'slug', 'descripcion'];

    // Relación: Una categoría tiene muchos productos [cite: 41-43]
    public function productos(): HasMany 
    {
        return $this->hasMany(Producto::class);
    }
}