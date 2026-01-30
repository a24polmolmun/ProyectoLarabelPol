@extends('app')

@section('content')
    <h1>Categorías</h1>

    <p>Crear nueva categoría:</p>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="name" required>
        <button type="submit">Guardar</button>
    </form>

    <br>

    <h3>Lista:</h3>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST">
                            @csrf 
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection