<?php

require_once 'pegaDadosServidor.php';

$cache = [];

function pegaPagina(string $url)
{
    if (isset($cache[$url])) {
        return $cache[$url];
    } else {
        $dados = pegaDadosServidor($url);
        $cache[$url] = $dados;
        return $dados;
    }
}

$html = pegaPagina("https://google.com");