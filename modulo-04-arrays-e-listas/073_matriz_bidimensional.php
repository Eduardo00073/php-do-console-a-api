<?php
/**
 * Exercício 073 — Matriz Bidimensional (Notas por Turma)
 *
 * @description Arrays de arrays para representar dados tabulares.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array 2D, acesso por duplo índice, loops aninhados
 */

$notas = [
    "6ºA" => [8.5, 7.0, 9.2, 6.5, 7.8],
    "7ºB" => [9.0, 6.0, 8.0, 7.5, 8.5],
    "8ºC" => [5.5, 7.2, 8.8, 9.5, 6.0],
];

echo "=== Quadro de Notas — Robótica ===\n";

foreach ($notas as $turma => $notasTurma) {
    $media = round(array_sum($notasTurma) / count($notasTurma), 1);
    $maior = max($notasTurma);
    $menor = min($notasTurma);
    echo "{$turma}: Notas=[" . implode(", ", $notasTurma) . "] Média={$media} Max={$maior} Min={$menor}\n";
}