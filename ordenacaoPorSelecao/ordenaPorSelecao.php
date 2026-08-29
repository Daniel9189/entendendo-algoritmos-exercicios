<?php

require_once 'buscaMenor.php';

function ordenaPorSelecao(array $array)
{
    $novoArray = [];
    $tamanhoInicial = count($array);
    for ($i = 0; $i < $tamanhoInicial; $i++) {
        $menor = buscaMenor($array);
        $novoArray[] = array_splice($array, $menor, 1)[0];
    }

    return $novoArray;
}

print_r(ordenaPorSelecao([4, 6, 4, 9, 8, 5, 3, 45, 1, 2, 65, 78, 59]));
