<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductoRequest;
use App\Http\Requests\ProductoRequest;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    public function index(IndexProductoRequest $request, ProductoQuery $query): AnonymousResourceCollection
    {
        return ProductoResource::collection($query->paginate($request->validated()));
    }

    public function show(Producto $producto): ProductoResource
    {
        return new ProductoResource($producto);
    }

    public function store(ProductoRequest $request, ProductoService $service): JsonResponse
    {
        return (new ProductoResource($service->save(new Producto, $request->validated())))
            ->response()->setStatusCode(201);
    }

    public function update(ProductoRequest $request, Producto $producto, ProductoService $service): ProductoResource
    {
        return new ProductoResource($service->save($producto, $request->validated()));
    }

    public function destroy(Producto $producto, ProductoService $service): Response
    {
        $service->delete($producto);

        return response()->noContent();
    }
}
