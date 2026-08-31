<?php

require_once 'vendeMangas.php';


function pesquisa(string $nome)
{
    $grafo = [
        "Daniel" => ["Letícia", "Raquel", "Mayara"],
        "Letícia" => ["Jorge", "Lavínia", "Braga"],
        "Raquel" => ["Gil Maik"],
        "Mayara" => ["Kailane", "Gabriel", "Letícia Maria"]
    ];

    $pesquisa = [];
    $pesquisa = $grafo[$nome] ?? [];
    $verificadas = [];

    while ($pesquisa) {
        $pessoa = array_shift($pesquisa);
        if (!in_array($pessoa, $verificadas)) {
            if (vendeMangas($pessoa)) {
                echo $pessoa . " é um vendedor de mangas!";
                return true;
            } else {
                if (isset($grafo[$pessoa]))
                $pesquisa = array_merge($pesquisa, $grafo[$pessoa]);
            }
            $verificadas[] = $pessoa;
        }
    }
    return false;
}

function rotinaMatinal() {
    $grafo = [
        "Acordar" => ["Praticar exercício", "Escovar os dentes", "Embrulhar o lanche"],
        "Praticar exercício" => ["Tomar banho"],
        "Escovar os dentes" => ["Tomar café da manhã"],
        "Tomar banho" => ["Trocar de roupa"]
    ];


}

pesquisa("Daniel");