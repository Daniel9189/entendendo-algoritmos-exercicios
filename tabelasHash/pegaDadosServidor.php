<?php

function pegaDadosServidor(string $url)
{
    $dados = @file_get_contents($url);
    return $dados;
}
