<?php

function soma(array $array)
{

    $resultado = 0;

    for ($i = 0; $i < count($array); $i++) {
        $resultado += $array[$i];
    }
    return $resultado;
}


echo soma([4, 6, 9, 8, 3, 5, 2, 6, 6, 9, 7, 1, 66]);
