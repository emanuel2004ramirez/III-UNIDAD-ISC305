<?php

namespace App\Queries;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductoQuery
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        $query = Producto::query()->orderByDesc('id');

        if (isset($filters['q'])) {
            $term = '%'.$filters['q'].'%';
            $query->where(function (Builder $query) use ($term): void {
                $query->whereLike('codigo', $term)->orWhereLike('nombre', $term);
            });
        }

        if (isset($filters['fecha_desde'])) {
            $query->whereDate('created_at', '>=', $filters['fecha_desde']);
        }

        if (isset($filters['fecha_hasta'])) {
            $query->whereDate('created_at', '<=', $filters['fecha_hasta']);
        }

        return $query->paginate((int) ($filters['per_page'] ?? 15))->appends($filters);
    }
}
