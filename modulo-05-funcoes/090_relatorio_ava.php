<?php
/**
 * Exercício 090 — Relatório Dinâmico do AVA
 *
 * @description Gera relatório de engajamento para o TCC de Pedagogia.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    função com cálculos complexos, formatação de relatório
 */

function gerarRelatorioAVA($alunosAtivos, $tarefasEntregues, $tarefasPorAluno = 5) {
    $totalEsperado     = $alunosAtivos * $tarefasPorAluno;
    $taxaEngajamento   = round(($tarefasEntregues / $totalEsperado) * 100, 1);
    $alunosInativos    = max(0, $alunosAtivos - ceil($tarefasEntregues / $tarefasPorAluno));
    
    return [
        "alunos"       => $alunosAtivos,
        "entregues"    => $tarefasEntregues,
        "esperado"     => $totalEsperado,
        "engajamento"  => $taxaEngajamento,
        "inativos"     => $alunosInativos,
    ];
}

echo "=== Relatório AVA — TCC Pedagogia ===\n\n";

$turmas = [
    ["nome" => "6ºA", "alunos" => 30, "entregas" => 120],
    ["nome" => "7ºB", "alunos" => 28, "entregas" => 95],
    ["nome" => "8ºC", "alunos" => 25, "entregas" => 110],
];

foreach ($turmas as $turma) {
    $r = gerarRelatorioAVA($turma['alunos'], $turma['entregas']);
    echo "Turma {$turma['nome']}: Engajamento {$r['engajamento']}% | Inativos estimados: {$r['inativos']}\n";
}