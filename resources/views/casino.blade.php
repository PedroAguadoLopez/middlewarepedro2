<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Casino del Resort</title>
</head>
<body>
    <h1>Sala de Juegos y Casino Exclusivo (+18)</h1>
    <p>Bienvenido a la zona de apuestas para adultos, {{ auth()->user()->name }}. ¡Mucha suerte!</p>

    <p><a href="{{ url('/panel') }}">Volver a mi habitación</a> | <a href="{{ url('/') }}">Ir al inicio</a></p>
</body>
</html>