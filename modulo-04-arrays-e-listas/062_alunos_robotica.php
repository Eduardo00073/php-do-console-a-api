<?php
/**
 * Exercício 062 — Alunos do Clube de Robótica
 *
 * @description Manipulação de arrays: push, pop, shift, unshift.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_push, array_pop, array_shift, array_unshift
 */

$alunos = ["Ana", "Pedro", "Lucas"];

echo "=== Clube de Robótica ===\n";
echo "Inicial: " . implode(", ", $alunos) . "\n";

// Adicionar ao final
array_push($alunos, "Beatriz", "João");
echo "Após push: " . implode(", ", $alunos) . "\n";

// Remover do final
$removido = array_pop($alunos);
echo "Pop (removeu): {$removido}\n";

// Adicionar ao início
array_unshift($alunos, "Maria");
echo "Após unshift: " . implode(", ", $alunos) . "\n";

// Remover do início
$primeiro = array_shift($alunos);
echo "Shift (removeu): {$primeiro}\n";

echo "Final: " . implode(", ", $alunos) . " (" . count($alunos) . " alunos)\n";