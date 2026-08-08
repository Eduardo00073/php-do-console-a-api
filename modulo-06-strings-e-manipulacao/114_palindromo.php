<?php
/**
 * Exercício 114 — Verificador de Palíndromo
 *
 * @description Verifica se uma palavra/frase é um palíndromo.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    strrev, strtolower, preg_replace, limpeza
 */

function ehPalindromo($texto) {
    // Remove acentos, espaços e pontuação
    $limpo = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($texto));
    $invertido = strrev($limpo);
    return $limpo === $invertido;
}

echo "=== Verificador de Palíndromo ===\n";

$testes = [
    "arara",
    "PHP",
    "Socorram me subi no onibus em Marrocos",
    "Arduino",
    "ovo",
    "reviver",
    "Fatec"
];

foreach ($testes as $t) {
    $resultado = ehPalindromo($t) ? "✓ SIM" : "✗ NÃO";
    echo "\"{$t}\": {$resultado}\n";
}