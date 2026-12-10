<p>{{ $productos->total() }} productos encontrados.</p>
@if ($productos->isEmpty())
    <p>No hay productos en esta página.</p>
@else
    <div class="tabla">
        <table>
            <thead>
                <tr><th scope="col">Código</th><th scope="col">Nombre</th><th scope="col">Unidad de medida</th><th scope="col">Acciones</th></tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->codigo }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->unidad_medida }}</td>
                        <td>
                            <a href="{{ route('productos.show', $producto) }}">Ver</a>
                            <a href="{{ route('productos.edit', $producto) }}">Editar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@if ($productos->hasPages())
    <nav aria-label="Paginación">
        @if ($productos->previousPageUrl())
            <a data-page-link href="{{ $productos->previousPageUrl() }}">Anterior</a>
        @endif
        <span>Página {{ $productos->currentPage() }} de {{ $productos->lastPage() }}</span>
        @if ($productos->nextPageUrl())
            <a data-page-link href="{{ $productos->nextPageUrl() }}">Siguiente</a>
        @endif
    </nav>
@endif
