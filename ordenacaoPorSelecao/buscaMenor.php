<?php

function buscaMenor(array $array)
{
    $menor = $array[0];
    $menorIndice = 0;

    for ($i = 0; $i < count($array); $i++) {
        if ($array[$i] < $menor) {
            $menor = $array[$i];
            $menorIndice = $i;
        }
    }

    return $menorIndice;
}
