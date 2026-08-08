<?php
/**
 * Exercício 094 — Arrow Functions (PHP 7.4+)
 *
 * @description Funções curtas com fn() => expressão.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    fn(), arrow function, expressões
 */

// Arrow functions são ideais para callbacks curtos
$dobro    = fn($n) => $n * 2;
$ehPar    = fn($n) => $n % 2 === 0;
$saudacao = fn($nome) => "Olá, {$nome}!";

echo "=== Arrow Functions ===\n";
echo "Dobro de 7: " . $dobro(7) . "\n";
echo "15 é par? " . ($ehPar(15) ? "Sim" : "Não") . "\n";
echo $saudacao("Eduardo") . "\n";

// Usando com array_map
$valores = [10, 20, 30, 40, 50];
$comDesconto = array_map(fn($v) => $v * 0.85, $valores);

echo "\nPreços com 15% de desconto:\n";
echo "Original: " . implode(", ", $valores) . "\n";
echo "Desconto: " . implode(", ", $comDesconto) . "\n";