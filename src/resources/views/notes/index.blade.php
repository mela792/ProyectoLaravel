@extends('notes.layouts.app')

@section('title', 'Listado de notas de Melanie')

@push('styles')
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
            color: #333;
        }

        .contenedor {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #253858;
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        th {
            background-color: #2563eb;
            color: white;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background-color: #f9fafb;
        }

        td a,
        td button {
            display: inline-block;
            padding: 8px 12px;
            margin: 2px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }

        td a {
            background-color: #2563eb;
        }

        td a:hover {
            background-color: #1d4ed8;
        }

        td button {
            background-color: #dc3545;
        }

        td button:hover {
            background-color: #b02a37;
        }

        td a.btn-ver {
            background-color: #16a34a;
        }

        td a.btn-ver:hover {
            background-color: #15803d;
        }

        .btn-crear {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 10px 18px;
            margin-bottom: 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn-crear:hover {
            background-color: #1d4ed8;
        }
    </style>
@endpush

@section('content')

    <div class="contenedor">

        <h1>Listado de notas de Melanie</h1>

        <a href="{{ route('notes.create') }}" class="btn-crear">
            + Crear nueva nota
        </a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Completada</th>
                    <th>Fecha límite</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($notes as $note)
                    <tr>
                        <td>{{ $note->id }}</td>
                        <td>{{ $note->title }}</td>
                        <td>{{ $note->description }}</td>
                        <td>{{ $note->done ? 'Sí' : 'No' }}</td>
                        <td>
                            {{ $note->deadline?->format('d/m/Y') ?? 'Sin fecha' }}
                        </td>

                        <td>
                            <a href="{{ route('notes.show', $note->id) }}" class="btn-ver">
                                Ver detalle
                            </a>

                            <a href="{{ route('notes.edit', $note->id) }}">
                                Editar
                            </a>

                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button type="submit" onclick="return confirm('¿Seguro que quieres eliminar esta nota?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            No hay notas registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection