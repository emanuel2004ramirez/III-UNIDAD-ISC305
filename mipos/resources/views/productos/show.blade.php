@extends('productos.layout')
@section('titulo', $producto->nombre)

@section('contenido')
    <dl>
        <dt>Código</dt><dd>{{ $producto->codigo }}</dd>
        <dt>Unidad de medida</dt><dd>{{ $producto->unidad_medida }}</dd>
        <dt>Descripción</dt><dd>{{ $producto->descripcion }}</dd>
    </dl>
    <p><a href="{{ route('productos.edit', $producto) }}">Editar producto</a></p>
    <details>
        <summary>Eliminar producto</summary>
        <p>Confirma que deseas retirar este registro del listado activo.</p>
        <form method="post" action="{{ route('productos.destroy', $producto) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Confirmar eliminación</button>
        </form>
    </details>
@endsection
