<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return $this->resource->only([
            'id', 'nombre', 'descripcion', 'codigo', 'unidad_medida',
            'created_by', 'updated_by', 'created_at', 'updated_at',
        ]);
    }
}
