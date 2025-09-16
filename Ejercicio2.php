<?php

/**
 * Problema de números Primos:
*Crea una función llamada esPrimo que determine si un número dado es primo o no. Un número primo es aquel que solo es divisible por 1 y por sí mismo.
 */
function esPrimo($num) {
    if ($num < 2) return false; 

    for ($i = 2; $i <= sqrt($num); $i++) {
        if ($num % $i == 0) return false; 
    }

    return true; 
}


$numero = 17;
if (esPrimo($numero)) {
    echo "$numero es un número primo.";
} else {
    echo "$numero no es un número primo.";
}
?>
