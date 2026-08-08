<?php
/**
 * Exercício 078 — Ficha de Aluno (Array Associativo Completo)
 *
 * @description Array associativo complexo representando um registro completo.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    arrays aninhados, acesso multinível
 */

$aluno = [
    "nome"      => "Lucas Ferreira",
    "turma"     => "8º Ano B",
    "idade"     => 13,
    "notas"     => [
        "Robótica"   => 9.0,
        "Matemática" => 7.5,
        "Português"  => 8.0,
    ],
    "frequencia" => 92,
    "projetos"   => ["Carrinho Micro:bit", "Semáforo Arduino"],
];

echo "=== Ficha do Aluno ===\n";
echo "Nome: {$aluno['nome']}\n";
echo "Turma: {$aluno['turma']}\n";
echo "Frequência: {$aluno['frequencia']}%\n";

echo "\nNotas:\n";
foreach ($aluno['notas'] as $materia => $nota) {
    echo "  {$materia}: {$nota}\n";
}

$mediaNotas = round(array_sum($aluno['notas']) / count($aluno['notas']), 1);
echo "Média geral: {$mediaNotas}\n";

echo "\nProjetos:\n";
foreach ($aluno['projetos'] as $p) {
    echo "  → {$p}\n";
}