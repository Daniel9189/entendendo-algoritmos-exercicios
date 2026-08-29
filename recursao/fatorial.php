<?php

function fat(int $number) {
    if ($number == 1) {
        return 1;
    }
    else {
        return $number * fat($number - 1);
    }
}

echo fat(5);