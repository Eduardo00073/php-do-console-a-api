<?php
/**
 * Exercício 091 — Fatorial Recursivo
 *
 * @description Função que chama a si mesma para calcular fatorial.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    recursão, caso base, chamada recursiva
 */

function fatorial($n) {
    // Caso base: para a recursão
    if ($n <= 1) return 1;
    // Chamada recursiva
    return $n * fatorial($n - 1);
}

echo "=== Fatorial Recursivo ===\n";

for ($i = 0; $i <= 10; $i++) {
    echo "{$i}! = " . fatorial($i) . "\n";
}