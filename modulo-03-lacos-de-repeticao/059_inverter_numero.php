<?php
/**
 * Exercício 059 — Inverter um Número
 *
 * @description Inverte os dígitos de um número inteiro usando operações matemáticas.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    while, módulo, divisão inteira, construção de número
 */

$original  = 54321;
$numero    = $original;
$invertido = 0;

while ($numero > 0) {
    $ultimoDigito = $numero % 10;      // Pega o último dígito
    $invertido = ($invertido * 10) + $ultimoDigito; // Constrói invertido
    $numero = intdiv($numero, 10);     // Remove o último dígito
}

echo "=== Inversor de Números ===\n";
echo "Original: {$original}\n";
echo "Invertido: {$invertido}\n";

// Verificando palíndromo numérico
echo "É palíndromo? " . ($original == $invertido ? "SIM" : "NÃO") . "\n";