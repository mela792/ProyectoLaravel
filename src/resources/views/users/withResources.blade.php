<h1>Usuarios con recursos</h1>

@foreach ($usuarios as $usuario)
    <h2>{{ $usuario->name }}</h2>

    <ul>
        @foreach ($usuario->recursos as $recurso)
            <li>
                {{ $recurso->titulo }} -
                {{ $recurso->descripcion }}
            </li>
        @endforeach
    </ul>
@endforeach
