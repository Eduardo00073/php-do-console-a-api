<?php
/**
 * Exercício 058 — Verificador de Números Primos
 *
 * @description Verifica se um número é primo testando divisores.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for, break, sqrt, otimização de loop
 */

$numero = 97;
$ehPrimo = true;

if ($numero <= 1) {
    $ehPrimo = false;
} else {
    // Basta testar divisores até a raiz quadrada
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            $ehPrimo = false;
            break;
        }
    }
}

echo "=== Verificador de Primos ===\n";
echo "{$numero} é primo? " . ($ehPrimo ? "SIM" : "NÃO") . "\n";

// Lista de primos até 50
echo "\nPrimos até 50: ";
for ($n = 2; $n <= 50; $n++) {
    $primo = true;
    for ($d = 2; $d <= sqrt($n); $d++) {
        if ($n % $d == 0) { $primo = false; break; }
    }
    if ($primo) echo "{$n} ";
}
echo "\n";