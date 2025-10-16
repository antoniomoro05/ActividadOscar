<?php
function calcularDescuento($precio, $categoria)
{
    $descuentos = [
        'electronica' => 0.15,
        'ropa' => 0.10,
        'alimentacion' => 0.05
    ];

    
    $descuento = $descuentos[strtolower($categoria)] ?? 0;

    $precioFinal = $precio - ($precio * $descuento);

    return $precioFinal;
}


echo calcularDescuento(1000, 'electronica'); // 850
echo "\n";
echo calcularDescuento(500, 'ropa'); // 450
echo "\n";
echo calcularDescuento(200, 'alimentacion'); // 190
echo "\n";
echo calcularDescuento(300, 'otra'); // 300 (No tiene descuento)
