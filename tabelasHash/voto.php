<?php


function verifica_eleitor(string $nome)
{
    static $votaram = [];

    if (isset($votaram[$nome])) {
        echo "Mande embora!\n";
    } else {
        $votaram[$nome] = true;
        echo "Deixe votar!\n";
    }
}

verifica_eleitor("Daniel");
verifica_eleitor("Daniel");
verifica_eleitor("Daniel");
verifica_eleitor("Nadson");