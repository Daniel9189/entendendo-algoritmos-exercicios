<?php

function listaTelefonica() {
    $listaTelefonica = [];

    $listaTelefonica["Yuri"] = 789456123;
    $listaTelefonica["Alice"] = 56482139;
    $listaTelefonica["Clerisvaldo"] = 785444125;

    echo $listaTelefonica["Clerisvaldo"] . PHP_EOL;
    print_r($listaTelefonica);
}

listaTelefonica();