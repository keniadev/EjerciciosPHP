
<?php

/*Problema de la serie Fibonacci:
Escribe una función llamada generar Fibonacci que reciba un número n como parámetro y genere los primeros n términos de la serie Fibonacci.
La serie comienza con 0 y 1, y cada término subsiguiente es la suma de los dos anteriores.*/

function generarFibonacci($n) {
    $fibonacci = [];

    
    if ($n >= 1) $fibonacci[] = 0;
    if ($n >= 2) $fibonacci[] = 1;

   
    for ($i = 2; $i < $n; $i++) {
        $fibonacci[] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }

    return $fibonacci;
}

$n = 10;
$resultado = generarFibonacci($n);
echo "Los primeros $n términos de Fibonacci son: " . implode(", ", $resultado);
?>
