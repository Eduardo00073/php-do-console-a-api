<?php
/**
 * Exercício 099 — Formatador de Moeda
 *
 * @description Funções para formatar valores monetários.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    number_format, formatação monetária, locale
 */

function moedaBR($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

function moedaUS($valor) {
    return "$" . number_format($valor, 2, '.', ',');
}

function converterBRLparaUSD($valorBRL, $cotacao = 5.25) {
    return round($valorBRL / $cotacao, 2);
}

echo "=== Formatador Monetário ===\n";

$precos = [45.90, 120.50, 1850.00, 89.90];

foreach ($precos as $preco) {
    $usd = converterBRLparaUSD($preco);
    echo moedaBR($preco) . " = " . moedaUS($usd) . "\n";
}