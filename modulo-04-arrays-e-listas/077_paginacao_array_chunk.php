<?php
/**
 * Exercício 077 — Paginação com array_chunk
 *
 * @description Divide um array grande em "páginas" menores.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_chunk, paginação, divisão de listas
 */

$todosAlunos = [];
for ($i = 1; $i <= 23; $i++) {
    $todosAlunos[] = "Aluno_{$i}";
}

$itensPorPagina = 5;
$paginas = array_chunk($todosAlunos, $itensPorPagina);

echo "=== Lista de Alunos — Paginação ===\n";
echo "Total: " . count($todosAlunos) . " alunos | {$itensPorPagina} por página\n\n";

foreach ($paginas as $numPag => $alunosPag) {
    $pagina = $numPag + 1;
    echo "--- Página {$pagina} ---\n";
    foreach ($alunosPag as $aluno) {
        echo "  {$aluno}\n";
    }
}