<?php
/**
 * Exercício 032 — Classificação de Nota por Conceito
 *
 * @description Converte nota numérica em conceito (A, B, C, D, E).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    match(true), faixas de valores, conversão conceitual
 */

$nota = 8.5;

$conceito = match(true) {
    $nota >= 9.0 => "A",
    $nota >= 7.0 => "B",
    $nota >= 5.0 => "C",
    $nota >= 3.0 => "D",
    default      => "E",
};

$situacao = match($conceito) {
    "A", "B" => "Aprovado",
    "C"      => "Recuperação",
    default  => "Reprovado",
};

echo "=== Boletim — Sistema AVA ===\n";
echo "Nota numérica: {$nota}\n";
echo "Conceito: {$conceito}\n";
echo "Situação: {$situacao}\n";