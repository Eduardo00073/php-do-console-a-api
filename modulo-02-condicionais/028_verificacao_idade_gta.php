<?php
/**
 * Exercício 028 — Verificação de Idade para Jogos
 *
 * @description Calcula a idade atual e verifica se pode jogar GTA VI.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    date(), cálculos com datas, comparação
 */

$anoNascimento  = 1998;
$mesNascimento  = 6;
$anoAtual       = (int) date("Y");
$mesAtual       = (int) date("m");

// Calcula idade considerando se já fez aniversário no ano
$idade = $anoAtual - $anoNascimento;
if ($mesAtual < $mesNascimento) {
    $idade--; // Ainda não fez aniversário este ano
}

$classificacao = 18;

echo "=== Verificador de Classificação Etária ===\n";
echo "Idade calculada: {$idade} anos\n";
echo "Jogo: GTA VI (Classificação: {$classificacao}+)\n";

if ($idade >= $classificacao) {
    echo "✓ Liberado para jogar.\n";
} else {
    $faltam = $classificacao - $idade;
    echo "✗ Bloqueado. Faltam {$faltam} ano(s).\n";
}