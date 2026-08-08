<?php
/**
 * Exercício 040 — Classificador de Números
 *
 * @description Verifica se um número é positivo/negativo/zero E par/ímpar.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    operador %, condições combinadas, null coalescing
 */

$numero = -7;

echo "=== Classificador Numérico ===\n";
echo "Número analisado: {$numero}\n";

// Sinal
if ($numero > 0) {
    echo "Sinal: POSITIVO (+)\n";
} elseif ($numero < 0) {
    echo "Sinal: NEGATIVO (-)\n";
} else {
    echo "Sinal: ZERO (neutro)\n";
}

// Paridade (não faz sentido para zero)
if ($numero != 0) {
    $paridade = ($numero % 2 == 0) ? "PAR" : "ÍMPAR";
    echo "Paridade: {$paridade}\n";
}

// Valor absoluto
echo "Valor absoluto: " . abs($numero) . "\n";