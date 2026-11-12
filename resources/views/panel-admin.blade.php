<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Oficina de Dirección</title>
</head>
<body>
    <h1>Oficina de Dirección - Panel de Administración</h1>
    <p>Acceso concedido. Bienvenido al centro de mando del Resort, Director {{ auth()->user()->name }}.</p>

    <p><a href="{{ url('/panel') }}">Ir a mi habitación</a> | <a href="{{ url('/') }}">Ir al inicio</a></p>
</body>
</html>