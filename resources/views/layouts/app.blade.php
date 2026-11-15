<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') - VoluntaRed</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- ENCABEZADO + MENÚ (cambia según el tipo de usuario) --}}
    <header class="encabezado">
        <div class="contenedor">
            <a class="marca" href="{{ route('inicio') }}">VoluntaRed</a>
            @include('partials.menu')
        </div>
    </header>

    <main class="contenedor">
        @yield('contenido')
    </main>

    {{-- PIE DE PÁGINA --}}
    <footer class="pie">
        VoluntaRed &middot; Portal de Gestión de Voluntariado &middot; Lenguaje de Programación III &middot; Universidad de Huánuco
    </footer>
</body>
</html>
