<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">
</head>

<body>

<header>

    <h1>Mi Proyecto Laravel</h1>

    <nav>
        <ul>
            <li><a href="{{ route('inicio') }}">Inicio</a></li>
            <li><a href="{{ route('sobre-mi') }}">Sobre mí</a></li>
            <li><a href="{{ route('materias') }}">Materias</a></li>
            <li><a href="{{ route('contacto') }}">Contacto</a></li>
            <li><a href="{{ route('productos.index') }}">Productos</a></li>
        </ul>
    </nav>

</header>

<main>

    @yield('content')

</main>

<footer>

    <p>SIS-500 - Laravel</p>

</footer>

</body>

</html>