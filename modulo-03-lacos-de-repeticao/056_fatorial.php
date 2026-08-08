<?php
/**
 * Exercício 056 — Cálculo de Fatorial
 *
 * @description Calcula n! (fatorial de n) usando um loop.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    fatorial, acumulador multiplicativo
 */

$n = 10;
$fatorial = 1;

for ($i = $n; $i >= 1; $i--) {
    $fatorial *= $i;
}

echo "=== Fatorial ===\n";
echo "{$n}! = {$fatorial}\n";

// Mostrando o cálculo
echo "Cálculo: ";
for ($i = $n; $i >= 1; $i--) {
    echo $i;
    if ($i > 1) echo " × ";
}
echo " = {$fatorial}\n";