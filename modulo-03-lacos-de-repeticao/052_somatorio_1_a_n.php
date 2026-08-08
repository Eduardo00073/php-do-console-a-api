<?php
/**
 * Exercício 052 — Somatório de 1 a N
 *
 * @description Soma todos os números inteiros de 1 até N usando loop.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    acumulador, padrão soma
 */

$n = 100;
$soma = 0;

for ($i = 1; $i <= $n; $i++) {
    $soma += $i;
}

// Verificação com fórmula de Gauss: n*(n+1)/2
$somaGauss = $n * ($n + 1) / 2;

echo "=== Somatório de 1 a {$n} ===\n";
echo "Resultado (loop): {$soma}\n";
echo "Resultado (Gauss): {$somaGauss}\n";
echo "Conferem? " . ($soma == $somaGauss ? "SIM ✓" : "NÃO ✗") . "\n";