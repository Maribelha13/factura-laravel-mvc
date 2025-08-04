<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FacturaController extends Controller
{
    public function index()
    {
        return view('factura');
    }

    public function calcular(Request $request)
    {
        $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'nombre_producto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'precio_unitario' => 'required|numeric|min:0.01',
            'iva_porcentaje' => 'nullable|numeric|min:0|max:100',
        ]);

        $nombreCliente = $request->input('nombre_cliente');
        $nombreProducto = $request->input('nombre_producto');
        $cantidad = $request->input('cantidad');
        $precioUnitario = $request->input('precio_unitario');
        $ivaPorcentaje = $request->input('iva_porcentaje', 15);

        $subtotal = $cantidad * $precioUnitario;
        $ivaMonto = $subtotal * ($ivaPorcentaje / 100);
        $totalPagar = $subtotal + $ivaMonto;

        return view('resultado_factura', [
            'nombreCliente' => $nombreCliente,
            'nombreProducto' => $nombreProducto,
            'cantidad' => $cantidad,
            'precioUnitario' => $precioUnitario,
            'subtotal' => $subtotal,
            'ivaPorcentaje' => $ivaPorcentaje,
            'ivaMonto' => $ivaMonto,
            'totalPagar' => $totalPagar,
        ]);
    }
}