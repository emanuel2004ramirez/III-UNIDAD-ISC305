<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') | MiPOS</title>
    <style>
        body { font: 1rem system-ui, sans-serif; color: #18312e; background: #f3f7f6; margin: 0; }
        main { max-width: 65rem; margin: auto; padding: 2rem 1rem; }
        a { color: #075d51; }
        label, input, select { display: block; }
        input, select, button { font: inherit; padding: .4rem; }
        button { cursor: pointer; }
        .filtros { display: flex; flex-wrap: wrap; align-items: end; gap: .75rem; }
        .tabla { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; background: white; }
        td, th { text-align: left; padding: .75rem; border-bottom: 1px solid #cedbd8; }
        [role=alert] { color: #9c2f21; }
        nav a + a { margin-left: 1rem; }
    </style>
</head>
<body>
<main>
    <nav aria-label="MiPOS">
        <a href="{{ route('dashboard') }}">Panel</a>
        <a href="{{ route('productos.index') }}">Productos</a>
    </nav>
    <h1>@yield('titulo')</h1>
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    @yield('contenido')
</main>
</body>
</html>
