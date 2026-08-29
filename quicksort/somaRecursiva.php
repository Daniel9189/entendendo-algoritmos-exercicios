<?php

function somaRecursiva(array $array)
{

    if (empty($array)) {
        return 0;
    } else {
        $primeiro = array_shift($array);
        return $primeiro + somaRecursiva($array);
    }
}

echo somaRecursiva([5, 6, 9, 5, 4, 1, 7, 6, 5, 123]);
