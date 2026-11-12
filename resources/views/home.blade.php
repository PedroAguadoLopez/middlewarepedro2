<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resort Digital - Home</title>
</head>
<body>
    <h1>Bienvenido al Resort Digital</h1>
    <p>Disfruta de nuestras instalaciones exclusivas. Accede a tu cuenta para visitar las zonas privadas.</p>

    <nav>
        <ul>
            <li><a href="{{ url('/') }}">Inicio</a></li>
            @guest
                <li><a href="{{ url('/login') }}">Iniciar Sesión</a></li>
                <li><a href="{{ url('/register') }}">Registrarse</a></li>
            @endguest
            @auth
                <li><a href="{{ url('/panel') }}">Mi Habitación (Panel Usuario)</a></li>
                <li><a href="{{ url('/casino') }}">Casino (+18)</a></li>
                <li><a href="{{ url('/admin') }}">Oficina de Dirección (Admin)</a></li>
                <li>
                    <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Cerrar Sesión ({{ auth()->user()->name }})</button>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>
</body>
</html>