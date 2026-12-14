@extends('notes.layouts.app')

@section('title', 'Detalle de nota de Melanie')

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

        p {
            margin: 15px 0;
            line-height: 1.6;
        }

        .btn-volver {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-volver:hover {
            background-color: #1d4ed8;
        }
    </style>
@endpush

@section('content')

    <div class="contenedor">

        <h1>Detalle de nota de Melanie</h1>

        <p><strong>ID:</strong> {{ $note->id }}</p>

        <p><strong>Título:</strong> {{ $note->title }}</p>

        <p><strong>Descripción:</strong> {{ $note->description }}</p>

        <p>
            <strong>Completada:</strong>
            {{ $note->done ? 'Sí' : 'No' }}
        </p>

        <p>
            <strong>Fecha límite:</strong>
            {{ $note->deadline?->format('d/m/Y') ?? 'Sin fecha' }}
        </p>

        <a href="{{ route('notes.index') }}" class="btn-volver">
            Volver al listado
        </a>

    </div>

@endsection