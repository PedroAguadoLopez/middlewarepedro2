<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Resort</title>
</head>
<body>
    <h1>Iniciar Sesión en el Resort</h1>
    <p>Introduce tus credenciales para acceder a las instalaciones privadas.</p>

    @if(session('error'))
        <p style="color: red; font-weight: bold;">{{ session('error') }}</p>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div>
            <label>Email:</label>
            <input type="email" name="email" required placeholder="admin@resort.com">
        </div>
        <br>
        <div>
            <label>Contraseña:</label>
            <input type="password" name="password" required value="12345678">
        </div>
        <br>
        <button type="submit">Entrar</button>
    </form>

    <hr>
    <p><strong>Usuarios de prueba (Contraseña: 12345678):</strong></p>
    <ul>
        <li>Admin (+18): admin@resort.com</li>
        <li>Adulto (+18): adulto@resort.com</li>
        <li>Menor (-18): menor@resort.com</li>
    </ul>

    <p><a href="{{ url('/') }}">Volver al inicio</a> | <a href="{{ url('/register') }}">Crear cuenta</a></p>
</body>
</html>