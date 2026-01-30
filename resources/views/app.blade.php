<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aplicación Tareas</title>
</head>
<body>

    <ul>
        <li><a href="{{ route('tasks.index') }}">Ir a Tareas</a></li>
        <li><a href="{{ route('categories.index') }}">Ir a Categorías</a></li>
    </ul>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @yield('content')

</body>
</html>