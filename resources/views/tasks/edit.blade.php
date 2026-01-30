@extends('app')

@section('content')
    <h1>Editar Tarea</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf 
        @method('PUT')

        <label>Título:</label><br>
        <input type="text" name="title" value="{{ $task->title }}" required>
        
        <br><br>

        <label>Categoría:</label><br>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Actualizar</button>
    </form>
@endsection