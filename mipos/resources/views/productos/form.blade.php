@extends('productos.layout')
@section('titulo', $producto->exists ? 'Editar producto' : 'Registrar producto')

@section('contenido')
    <form method="post" action="{{ $producto->exists ? route('productos.update', $producto) : route('productos.store') }}">
        @csrf
        @if ($producto->exists)
            @method('PUT')
        @endif
        <p>
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" maxlength="255" value="{{ old('nombre', $producto->nombre) }}" required>
            @error('nombre') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="4" maxlength="16383" required>{{ old('descripcion', $producto->descripcion) }}</textarea>
            @error('descripcion') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="codigo">Código</label>
            <input id="codigo" name="codigo" maxlength="16383" value="{{ old('codigo', $producto->codigo) }}" required>
            @error('codigo') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <p>
            <label for="unidad_medida">Unidad de medida</label>
            <input id="unidad_medida" name="unidad_medida" maxlength="16383" value="{{ old('unidad_medida', $producto->unidad_medida) }}" required>
            @error('unidad_medida') <span role="alert">{{ $message }}</span> @enderror
        </p>
        <button type="submit">Guardar</button>
        <a href="{{ route('productos.index') }}">Cancelar</a>
    </form>
@endsection
