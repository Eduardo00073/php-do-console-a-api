<?php
/**
 * Exercício 051 — Tabuada Completa
 *
 * @description Gera a tabuada de multiplicação de um número (1 a 10).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for, multiplicação, formatação de saída
 */

$numero = 7;

echo "=== Tabuada do {$numero} ===\n";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "{$numero} x {$i} = {$resultado}\n";
}