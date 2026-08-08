<?php
/**
 * Exercício 057 — Conjectura de Collatz
 *
 * @description Se par, divide por 2; se ímpar, multiplica por 3 e soma 1.
 *              Sempre chega a 1 (não provado, mas nunca falhou).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    while, condições dentro do loop, algoritmo clássico
 */

$numero = 27;
$passos = 0;

echo "=== Conjectura de Collatz (n={$numero}) ===\n";
echo $numero;

while ($numero != 1) {
    if ($numero % 2 == 0) {
        $numero = $numero / 2;
    } else {
        $numero = ($numero * 3) + 1;
    }
    $passos++;
    echo " → {$numero}";
}

echo "\nChegou a 1 em {$passos} passos.\n";