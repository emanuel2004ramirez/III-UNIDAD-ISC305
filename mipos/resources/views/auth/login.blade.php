<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | MiPOS</title>
</head>
<body>
    <main>
        <h1>Iniciar sesión en MiPOS</h1>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <p>
                <label for="email">Correo electrónico</label><br>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required>
                @error('email') <span role="alert">{{ $message }}</span> @enderror
            </p>
            <p>
                <label for="password">Contraseña</label><br>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
                @error('password') <span role="alert">{{ $message }}</span> @enderror
            </p>
            <button type="submit">Ingresar</button>
        </form>
    </main>
</body>
</html>
