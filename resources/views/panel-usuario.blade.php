<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Habitación del Cliente</title>
</head>
<body>
    <h1>Habitación Privada del Cliente</h1>
    <p>Bienvenido a tu habitación privada, <strong>{{ auth()->user()->name }}</strong> (Edad: {{ auth()->user()->age }} años).</p>

    @if(session('error'))
        <p style="color: red; font-weight: bold;">{{ session('error') }}</p>
    @endif

    <ul>
        <li><a href="{{ url('/') }}">Ir a la Recepción (Home)</a></li>
        <li><a href="{{ url('/casino') }}">Ir al Casino</a></li>
        <li><a href="{{ url('/admin') }}">Ir a Oficina de Dirección</a></li>
    </ul>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit">Salir del Resort (Cerrar Sesión)</button>
    </form>
</body>
</html>