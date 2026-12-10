<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        return [
            'nombre' => [...$presence, 'string', 'max:255'],
            'descripcion' => [...$presence, 'string', 'max:16383'],
            'codigo' => [...$presence, 'string', 'max:16383'],
            'unidad_medida' => [...$presence, 'string', 'max:16383'],
        ];
    }
}
