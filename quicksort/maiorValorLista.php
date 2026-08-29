<?php

function maiorValor(array $array)
{
    if (count($array) == 1) {
        return $array[0];
    }

    if (empty($array)) {
        return null;
    }
    $primeiro = array_shift($array);
    $sub_max = maiorValor($array);
    if ($primeiro > $sub_max) {
        return $primeiro;
    } else {
        return $sub_max;
    }
}


echo maiorValor([1, 6, 5, 8, 3, 7, 10, 89]);
