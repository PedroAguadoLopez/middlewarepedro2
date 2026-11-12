<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Resort</title>
</head>
<body>
    <h1>Registro de Nuevos Clientes</h1>
    <p>Completa el formulario para reservar tu acceso en el Resort Digital.</p>

    <form action="{{ url('/register') }}" method="POST">
        @csrf
        <div>
            <label>Nombre:</label>
            <input type="text" name="name" required>
        </div>
        <br>
        <div>
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        <br>
        <div>
            <label>Edad:</label>
            <input type="number" name="age" required min="1">
        </div>
        <br>
        <div>
            <label>Contraseña:</label>
            <input type="password" name="password" required>
        </div>
        <br>
        <button type="submit">Registrarse</button>
    </form>

    <p><a href="{{ url('/') }}">Volver al inicio</a> | <a href="{{ url('/login') }}">Ya tengo cuenta</a></p>
</body>
</html>