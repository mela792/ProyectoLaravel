@extends('notes.layouts.app')

@section('title', 'Editar nota de Melanie')

@push('styles')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            padding: 40px;
            color: #333;
        }

        .contenedor {
            background-color: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #253858;
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .checkbox {
            margin-top: 15px;
        }

        button,
        .btn-volver {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover,
        .btn-volver:hover {
            background-color: #1d4ed8;
        }
    </style>
@endpush

@section('content')

    <div class="contenedor">

        <h1>Editar nota de Melanie</h1>

        <form action="{{ route('notes.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="title">Título:</label>
            <input type="text" id="title" name="title" value="{{ old('title', $note->title) }}" required>

            <label for="description">Descripción:</label>
            <textarea id="description" name="description">{{ old('description', $note->description) }}</textarea>

            <div class="checkbox">
                <label>
                    <input type="checkbox" name="done" value="1" {{ old('done', $note->done) ? 'checked' : '' }}>
                    Completada
                </label>
            </div>

            <label for="deadline">Fecha límite:</label>
            <input type="date" id="deadline" name="deadline"
                value="{{ old('deadline', $note->deadline?->format('Y-m-d')) }}">

            <button type="submit">Actualizar nota</button>

            <a href="{{ route('notes.index') }}" class="btn-volver">
                Volver al listado
            </a>
        </form>

    </div>

@endsection