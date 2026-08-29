<?php

function pesquisaBinaria($lista, $item)
{
    $baixo = 0;
    $alto = count($lista) - 1;

    while ($baixo <= $alto) {
        $meio = floor(($baixo + $alto) / 2);
        $chute = $lista[$meio];

        if ($chute == $item) {
            return $meio;
        }
        if ($chute > $item) {
            $alto = $meio - 1;
        } else {
            $baixo = $meio + 1;
        }
    }

    return null;
}

$lista = [1, 6, 8, 9, 12, 153, 254, 300];

// echo pesquisaBinaria($lista, 153);

function binarySearch($array, $target)
{
    $baixo = 0;
    $alto = count($array) - 1;

    while ($baixo <= $alto) {
        $meio = floor(($baixo + $alto) / 2);
        $chute = $array[$meio];

        if ($chute == $target) {
            return $meio;
        }
        if ($chute < $target) {
            $baixo = $meio + 1;
        } else {
            $alto = $meio - 1;
        }
    }

    return null;
}

$array = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 512, 623, 652, 2000, 4102, 5748, 15028];

echo binarySearch($array, 2000);
