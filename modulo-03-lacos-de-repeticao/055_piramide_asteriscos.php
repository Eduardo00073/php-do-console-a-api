<?php
/**
 * Exercício 055 — Pirâmide de Asteriscos
 *
 * @description Desenha padrões visuais usando loops aninhados.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    loops aninhados, str_repeat, padrões
 */

$altura = 7;

echo "=== Pirâmide — Exercício Visual ===\n\n";

// Triângulo alinhado à esquerda
echo "Triângulo:\n";
for ($i = 1; $i <= $altura; $i++) {
    echo str_repeat("*", $i) . "\n";
}

// Pirâmide centralizada
echo "\nPirâmide:\n";
for ($i = 1; $i <= $altura; $i++) {
    $espacos = str_repeat(" ", $altura - $i);
    $estrelas = str_repeat("* ", $i);
    echo $espacos . $estrelas . "\n";
}