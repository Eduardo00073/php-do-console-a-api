<?php
/**
 * Exercício 053 — Sequência de Fibonacci
 *
 * @description Gera os N primeiros termos da sequência de Fibonacci.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    sequência, variáveis auxiliares, troca de valores
 */

$termos = 15;

echo "=== Sequência de Fibonacci ({$termos} termos) ===\n";

$a = 0;
$b = 1;

for ($i = 1; $i <= $termos; $i++) {
    echo "{$a} ";
    $temp = $a + $b;
    $a = $b;
    $b = $temp;
}
echo "\n";