<?php
/**
 * Exercício 069 — Transformação com array_map
 *
 * @description Aplica uma função a todos os elementos de um array.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_map, callback, transformação
 */

$nomes = ["eduardo", "gabriel", "heloisa", "ana paula"];

// Capitalizar cada nome
$nomesFormatados = array_map('ucwords', $nomes);
echo "=== Nomes Formatados ===\n";
echo implode(", ", $nomesFormatados) . "\n";

// Converter notas de 0-100 para 0-10
$notas100 = [85, 92, 70, 100, 58];
$notas10 = array_map(fn($n) => $n / 10, $notas100);
echo "\nNotas convertidas (0-10): " . implode(", ", $notas10) . "\n";

// Gerar e-mails automáticos
$alunos = ["lucas", "beatriz", "joao"];
$emails = array_map(fn($a) => "{$a}@colegioxv.edu.br", $alunos);
echo "\nE-mails gerados:\n";
foreach ($emails as $email) {
    echo "  → {$email}\n";
}