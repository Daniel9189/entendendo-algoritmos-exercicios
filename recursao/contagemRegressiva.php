<?php

function regressiva(int $n) {
    print $n . ", ";
    if ($n <= 1) {
        return null;
    }
    else {
        return regressiva($n - 1);
    }
}

regressiva(15);