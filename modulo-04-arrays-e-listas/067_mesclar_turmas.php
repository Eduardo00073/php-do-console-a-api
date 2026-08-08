<?php
/**
 * Exercício 067 — Mesclar Turmas do AVA
 *
 * @description Combinar arrays com array_merge e array_unique.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_merge, array_unique, junção de listas
 */

$turma8A = ["Alice", "Bob", "Carlos", "Diana"];
$turma8B = ["Elena", "Carlos", "Fábio"]; // Carlos duplicado
$reforco = ["George", "Alice"]; // Alice duplicada

$todasTurmas = array_merge($turma8A, $turma8B, $reforco);
$alunosUnicos = array_values(array_unique($todasTurmas));

echo "=== Mesclagem de Turmas — AVA ===\n";
echo "8ºA: " . implode(", ", $turma8A) . "\n";
echo "8ºB: " . implode(", ", $turma8B) . "\n";
echo "Reforço: " . implode(", ", $reforco) . "\n";
echo "Todos (com duplicatas): " . count($todasTurmas) . " registros\n";
echo "Únicos: " . implode(", ", $alunosUnicos) . " (" . count($alunosUnicos) . " alunos)\n";