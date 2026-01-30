@extends('app')

@section('content')
    <h1>Lista de Tareas</h1>
    
    <a href="{{ route('tasks.create') }}">Agregar nueva tarea</a>
    
    <br><br>

    <table border="1">
        <thead>
            <tr>
                <th>Título</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->category->name }}</td>
                    <td>
                        <a href="{{ route('tasks.edit', $task) }}">Editar</a>
                        
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                            @csrf 
                            @method('DELETE')
                            <button type="submit">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection