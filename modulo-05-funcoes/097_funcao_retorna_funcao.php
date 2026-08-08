<?php
/**
 * Exercício 097 — Função que Retorna Função
 *
 * @description Padrão "factory" — uma função cria outra customizada.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    higher-order function, factory pattern
 */

function criarMultiplicador($fator) {
    return function($numero) use ($fator) {
        return $numero * $fator;
    };
}

$dobro  = criarMultiplicador(2);
$triplo = criarMultiplicador(3);
$metade = criarMultiplicador(0.5);

echo "=== Fábrica de Multiplicadores ===\n";
echo "Dobro de 15: " . $dobro(15) . "\n";
echo "Triplo de 15: " . $triplo(15) . "\n";
echo "Metade de 15: " . $metade(15) . "\n";