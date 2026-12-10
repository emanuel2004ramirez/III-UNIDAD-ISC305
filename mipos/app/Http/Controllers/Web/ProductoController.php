<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexProductoRequest;
use App\Http\Requests\ProductoRequest;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductoController extends Controller
{
    public function index(IndexProductoRequest $request, ProductoQuery $query): View
    {
        $filters = $request->validated();

        return view($request->ajax() ? 'productos.tabla' : 'productos.index', [
            'productos' => $query->paginate($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('productos.form', ['producto' => new Producto]);
    }

    public function show(Producto $producto): View
    {
        return view('productos.show', compact('producto'));
    }

    public function edit(Producto $producto): View
    {
        return view('productos.form', compact('producto'));
    }

    public function store(ProductoRequest $request, ProductoService $service): RedirectResponse
    {
        $producto = $service->save(new Producto, $request->validated());

        return to_route('productos.show', $producto)->with('status', 'Producto registrado.');
    }

    public function update(ProductoRequest $request, Producto $producto, ProductoService $service): RedirectResponse
    {
        $service->save($producto, $request->validated());

        return to_route('productos.show', $producto)->with('status', 'Producto actualizado.');
    }

    public function destroy(Producto $producto, ProductoService $service): RedirectResponse
    {
        $service->delete($producto);

        return to_route('productos.index')->with('status', 'Producto eliminado.');
    }
}
