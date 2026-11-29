@props(['ciudad', 'imagen', 'precio', 'duracion', 'descripcion', 'enlace'])

<div class="card">
    <img src="{{ $imagen }}" alt="{{ $ciudad }}">

    <h2>{{ $ciudad }}</h2>

    <p>{{ $descripcion }}</p>

    <p>Precio: {{ $precio }} €</p>

    <p>Duración: {{ $duracion }} días</p>

    <a href="{{ $enlace }}">Más información</a>
</div>
