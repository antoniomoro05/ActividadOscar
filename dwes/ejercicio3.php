<?php
function validarContraseña($pass) {
    // DEBIL
    if (strlen($pass) <= 8) {
        return "DEBIL";
    }

    // Miramos si contiene al menos una mayúscula
    $tieneMayuscula = preg_match('/[A-Z]/', $pass);

    // Miramos si contiene al menos un número
    $tieneNumero = preg_match('/[0-9]/', $pass);

    // FUERTE
    if ($tieneMayuscula && $tieneNumero) {
        return "FUERTE";
    }

    // MEDIA
    return "MEDIA";
}


echo validarContraseña("abc");           
echo validarContraseña("abcdefghij");   
echo validarContraseña("Abcdefg123");   
?>
