<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Usuarios</title>
</head>

<body>
    <h1>Lista de usuarios</h1>

    @if ($users->isEmpty())
        <p>No hay usuarios registrados.</p>
    @else
        <ul>
            @foreach ($users as $user)
                <li>
                    {{ $user->name }} - {{ $user->email }} - CP: {{ $user->zipCode }}

                    @switch(true)
                        @case($user->age < 18)
                            <p>{{ $user->name }} es menor de edad.</p>
                            @break

                        @case($user->age >= 18 && $user->age <= 65)
                            <p>{{ $user->name }} es adulto.</p>
                            @break

                        @default
                            <p>{{ $user->name }} es jubilado.</p>
                    @endswitch
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>