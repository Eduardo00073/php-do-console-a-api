<?php
/**
 * Exercício 096 — Closures (Funções Anônimas com Escopo)
 *
 * @description Closures capturam variáveis do escopo externo com `use`.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    closure, use, escopo capturado
 */

$escola = "Escola de Tecnologia";
$professor = "Eduardo";

// A closure "captura" variáveis externas com use()
$gerarBoletim = function($aluno, $nota) use ($escola, $professor) {
    $status = $nota >= 6 ? "Aprovado" : "Reprovado";
    return "[{$escola}] {$aluno}: {$nota} ({$status}) — Prof. {$professor}";
};

echo "=== Closures com use() ===\n";
echo $gerarBoletim("Ana", 8.5) . "\n";
echo $gerarBoletim("Pedro", 5.0) . "\n";
echo $gerarBoletim("Lucas", 7.0) . "\n";