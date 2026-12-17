<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Detalles del producto</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 40px;
        }

        .contenedor {
            max-width: 550px;
            margin: auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        .dato {
            margin-bottom: 18px;
            padding: 12px;
            background-color: #f8fafc;
            border-radius: 6px;
        }

        .dato strong {
            color: #1e3a8a;
        }

        .botones {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .boton {
            flex: 1;
            padding: 12px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 6px;
        }

        .boton:hover {
            background-color: #1d4ed8;
        }

        .volver {
            background-color: #64748b;
        }

        .volver:hover {
            background-color: #475569;
        }
    </style>
</head>

<body>

    <div class="contenedor">

        <h1>Detalles del producto</h1>

        <div class="dato">
            <strong>ID:</strong> {{ $product->id }}
        </div>

        <div class="dato">
            <strong>Nombre:</strong> {{ $product->name }}
        </div>

        <div class="dato">
            <strong>Descripción:</strong> {{ $product->description }}
        </div>

        <div class="dato">
            <strong>Precio:</strong> {{ $product->price }} €
        </div>

        <div class="dato">
            <strong>Stock:</strong> {{ $product->stock }}
        </div>

        <div class="botones">
            <a class="boton" href="{{ route('product.edit', $product->id) }}">
                Editar
            </a>

            <a class="boton volver" href="{{ route('product.index') }}">
                Volver al listado
            </a>
        </div>

    </div>

</body>

</html>