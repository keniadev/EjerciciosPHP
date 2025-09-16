<?php

/*
 * Problema de Palíndromos:
*Implementa una función llamada esPalindromo que determine si una cadena de texto dada es un palíndromo. 
*Un palíndromo es una palabra, frase o secuencia que se lee igual en ambas direcciones.
 */
function esPalindromo($cadena) {

    $cadenaLimpia = strtolower(str_replace(' ', '', $cadena));
    return $cadenaLimpia === strrev($cadenaLimpia);
}

$texto = "Anita lava la tina";
if (esPalindromo($texto)) {
    echo "\"$texto\" es un palíndromo.";
} else {
    echo "\"$texto\" no es un palíndromo.";
}
?>
