<?php

namespace App\Services;

use App\Models\Producto;
use RuntimeException;

class ProductoService
{
    public function save(Producto $producto, array $data): Producto
    {
        return $producto->getConnection()->transaction(function () use ($producto, $data): Producto {
            if ($producto->exists) {
                $producto = Producto::lockForUpdate()->findOrFail($producto->getKey());
            }

            $producto->fill($data)->save();

            return $producto->refresh();
        });
    }

    public function delete(Producto $producto): void
    {
        $producto->getConnection()->transaction(function () use ($producto): void {
            $current = Producto::lockForUpdate()->findOrFail($producto->getKey());
            if ($current->delete() === false) {
                throw new RuntimeException('No se pudo eliminar el producto.');
            }
        });
    }
}
