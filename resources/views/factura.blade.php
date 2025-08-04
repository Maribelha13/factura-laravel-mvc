<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generar Factura</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .error { color: red; font-size: 0.9em; margin-top: -10px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Generar Factura</h1>

        @if ($errors->any())
            <div style="background-color: #ffe6e6; border: 1px solid #ffb3b3; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
                <h4 style="color: #cc0000; margin-top: 0;">¡Error! Por favor, corrige los siguientes problemas:</h4>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li style="color: #cc0000;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/factura" method="POST">
            @csrf
            <label for="nombre_cliente">Nombre del Cliente:</label>
            <input type="text" id="nombre_cliente" name="nombre_cliente" value="{{ old('nombre_cliente') }}" required>

            <label for="nombre_producto">Nombre del Producto:</label>
            <input type="text" id="nombre_producto" name="nombre_producto" value="{{ old('nombre_producto') }}" required>

            <label for="cantidad">Cantidad de Productos:</label>
            <input type="number" id="cantidad" name="cantidad" min="1" value="{{ old('cantidad') }}" required>

            <label for="precio_unitario">Precio Unitario ($):</label>
            <input type="number" id="precio_unitario" name="precio_unitario" step="0.01" min="0.01" value="{{ old('precio_unitario') }}" required>

            <label for="iva_porcentaje">Porcentaje de IVA (Opcional, por defecto 15%):</label>
            <input type="number" id="iva_porcentaje" name="iva_porcentaje" step="0.01" min="0" max="100" value="{{ old('iva_porcentaje') }}">

            <button type="submit" style="background-color: #28a745; color: white; border: none; padding: 12px; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%;">Calcular Total</button>
        </form>
    </div>
</body>
</html>