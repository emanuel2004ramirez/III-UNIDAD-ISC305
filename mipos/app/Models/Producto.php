<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends ModelBase
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = ['nombre', 'descripcion', 'codigo', 'unidad_medida'];
}
