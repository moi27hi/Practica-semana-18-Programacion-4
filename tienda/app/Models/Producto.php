<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = ['nombre', 'precio', 'descripcion', 'stock', 'categoria'];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
