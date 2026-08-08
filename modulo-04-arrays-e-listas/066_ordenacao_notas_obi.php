<?php
/**
 * Exercício 066 — Ordenação de Notas do Simulado OBI
 *
 * @description Funções de ordenação: sort, rsort, asort, arsort.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    sort, rsort, asort, arsort, ordenação
 */

$notas = [
    "Beatriz" => 890,
    "Lucas"   => 420,
    "Ana"     => 950,
    "Pedro"   => 310,
    "João"    => 780
];

echo "=== Ranking OBI — Simulado ===\n";

// arsort mantém as chaves e ordena por valor (decrescente)
arsort($notas);

$posicao = 1;
foreach ($notas as $aluno => $nota) {
    echo "{$posicao}º — {$aluno}: {$nota} pontos\n";
    $posicao++;
}