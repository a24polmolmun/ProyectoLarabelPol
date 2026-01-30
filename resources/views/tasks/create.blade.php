@extends('app')

@section('content')
    <h1>Nueva Tarea</h1>
    
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label>Título:</label><br>
        <input type="text" name="title" required>
        
        <br><br>

        <label>Categoría:</label><br>
        <select name="category_id">
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>

        <br><br>

        <button type="submit">Guardar</button>
    </form>
@endsection