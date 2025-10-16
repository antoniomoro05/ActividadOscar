<?php
function encontrarMaximo($array) {
    // Miramos que el array no esté vacío
    if (empty($array)) 
    {
        return null; 
    }

   
    $maximo = $array[0];

    // Recorremos el array
    foreach ($array as $numero) 
    {
        if ($numero > $maximo) 
        {
            $maximo = $numero; 
        }
    }

    return $maximo;
}


$numeros = [4, 7, 1, 9, 3];
echo "El número máximo es: " . encontrarMaximo($numeros);
?>
