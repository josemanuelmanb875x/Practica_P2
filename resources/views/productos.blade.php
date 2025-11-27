<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: flex-start; /* Alineado arriba para listas largas */
            min-height: 100vh;
            margin: 0;
            padding: 2rem 0;
            background-color: #111111;
            color: #e0f2f7;
        }
        
        .container {
            width: 90%;
            max-width: 1000px;
            text-align: center;
        }

        h1 {
            color: #007bff;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            text-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
        }

        /* Estilos de la Tabla */
        .products-table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(33, 33, 33, 0.85);
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(0, 123, 255, 0.2);
        }

        .products-table th, .products-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .products-table th {
            background-color: #007bff;
            color: white;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        .products-table tr:last-child td {
            border-bottom: none;
        }

        .products-table tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .price {
            color: #2ecc71; /* Verde para dinero */
            font-weight: bold;
            font-family: monospace;
            font-size: 1.1rem;
        }

        .stock-badge {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.85rem;
        }

        .cta-button {
            display: inline-block;
            margin-top: 2rem;
            background-color: transparent;
            color: #007bff;
            border: 2px solid #007bff;
            padding: 0.8em 2em;
            border-radius: 0.75rem;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .cta-button:hover {
            background-color: #007bff;
            color: white;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Inventario de Productos</h1>

        <table class="products-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                {{-- Bucle Foreach de Blade --}}
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td><strong>{{ $producto->nombre }}</strong></td>
                        <td>{{ $producto->descripcion }}</td>
                        <td class="price">${{ number_format($producto->precio, 2) }}</td>
                        <td><span class="stock-badge">{{ $producto->stock }} unid.</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/bienvenida" class="cta-button">Volver al Inicio</a>
    </div>
</body>
</html>