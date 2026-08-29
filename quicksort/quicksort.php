<?php

function quicksort(array $array)
{
    if (count($array) < 2) {
        return $array;
    } else {
        $pivo = array_shift($array);
        $menores = [];
        $maiores = [];
        for ($i = 0; $i < count($array); $i++) {
            if ($array[$i] < $pivo) {
                $menores[] = $array[$i];
            } else {
                $maiores[] = $array[$i];
            }
        }
        return array_merge(quicksort($menores), [$pivo], quicksort($maiores));
    }
}

print_r(quicksort([1, 6, 5, 9, 2, 1, 0, 4, 7]));