<?php

require_once 'sauda2.php';
require_once 'tchau.php';

function pilhaDeChamada(string $nome) {
    echo "Olá, " . $nome . "!" . PHP_EOL;
    sauda2($nome);
    echo "preparando para dizer tchau..." . PHP_EOL;
    tchau();
}

pilhaDeChamada("Daniel");