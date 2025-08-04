<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado de Factura</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; background-color: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        ul { list-style: none; padding: 0; margin-top: 20px; }
        li { margin-bottom: 10px; font-size: 1.1em; color: #555; }
        strong { display: inline-block; width: 180px; color: #333; }
        .total { font-size: 1.5em; font-weight: bold; color: #007bff; text-align: center; margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee; }
        .back-button { display: block; width: calc(100% - 22px); padding: 10px; margin-top: 20px; background-color: #6c757d; color: white; text-align: center; text-decoration: none; border-radius: 4px; }
        .back-button:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resultado de la Factura</h1>
        <ul>
            <li><strong>Cliente:</strong> {{ $nombreCliente }}</li>
            <li><strong>Producto:</strong> {{ $nombreProducto }}</li>
            <li><strong>Cantidad:</strong> {{ $cantidad }}</li>
            <li><strong>Precio Unitario:</strong> ${{ number_format($precioUnitario, 2) }}</li>
            <li><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</li>
            <li><strong>IVA ({{ $ivaPorcentaje }}%):</strong> ${{ number_format($ivaMonto, 2) }}</li>
        </ul>
        <div class="total" style="color: #dc3545;">
Total a Pagar: ${{ number_format($totalPagar, 2) }}
</div>
        <a href="/factura" class="back-button">Volver al formulario</a>
    </div>
</body>
</html>