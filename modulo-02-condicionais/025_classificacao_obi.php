<?php
/**
 * Exercício 025 — Classificação no Simulado OBI
 *
 * @description Determina a faixa de classificação do aluno na OBI.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    if/elseif/else, múltiplas faixas
 */

$pontuacao  = 850;
$nomeAluno  = "Beatriz Oliveira";

echo "=== Simulado OBI — Olimpíada Brasileira de Informática ===\n";
echo "Participante: {$nomeAluno}\n";
echo "Pontuação: {$pontuacao}\n";
echo "Resultado: ";

if ($pontuacao >= 950) {
    echo "🥇 Medalha de Ouro — Classificado para a Nacional!\n";
} elseif ($pontuacao >= 900) {
    echo "🥈 Medalha de Prata — Classificado para a Fase 2.\n";
} elseif ($pontuacao >= 700) {
    echo "🥉 Menção Honrosa — Bom desempenho, continue treinando.\n";
} elseif ($pontuacao >= 400) {
    echo "📋 Participação — Revise lógica de programação.\n";
} else {
    echo "❌ Abaixo do mínimo — Reforce os fundamentos.\n";
}