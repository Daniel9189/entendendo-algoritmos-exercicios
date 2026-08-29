<?php

function procurePelaChave(array $caixaPrincipal) {
    $pilha = [$caixaPrincipal];

    while (!empty($pilha)) {
        $caixa = array_pop($pilha);

        for ($i = 0; $i < count($caixa); $i++) {
            if ($caixa[$i]->maisUmaCaixa()) {
                array_push($pilha, $caixa[$i]);
            }
            elseif ($caixa[$i]->eUmaChave()) {
                echo "Achei a chave!";
            }
        }
    }
}