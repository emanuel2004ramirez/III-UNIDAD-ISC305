@extends('productos.layout')
@section('titulo', 'Productos')

@section('contenido')
    <p><a href="{{ route('productos.create') }}">Registrar producto</a></p>
    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <form class="filtros" method="get" action="{{ route('productos.index') }}" data-list-form data-region="productos-resultados">
        <label>Buscar por Código o nombre
            <input type="search" name="q" maxlength="100" value="{{ $filters['q'] ?? '' }}">
        </label>
        <label>Creada desde
            <input type="date" name="fecha_desde" value="{{ $filters['fecha_desde'] ?? '' }}">
        </label>
        <label>Creada hasta
            <input type="date" name="fecha_hasta" value="{{ $filters['fecha_hasta'] ?? '' }}">
        </label>
        <label>Por página
            <select name="per_page">
                @foreach ([10, 15, 25, 50] as $size)
                    <option value="{{ $size }}" @selected(($filters['per_page'] ?? 15) == $size)>{{ $size }}</option>
                @endforeach
            </select>
        </label>
        <button type="submit">Buscar</button>
        <a href="{{ route('productos.index') }}">Limpiar filtros</a>
    </form>
    <p data-list-status aria-live="polite"></p>
    <section id="productos-resultados" aria-label="Resultados">
        @include('productos.tabla')
    </section>
    <script type="module" src="{{ asset('js/listado-productos.js') }}"></script>
@endsection
