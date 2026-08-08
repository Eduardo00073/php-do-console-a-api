<?php
/**
 * Exercício 039 — Detector de Estação do Ano
 *
 * @description Determina a estação do ano com base no mês atual.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    switch com agrupamento de cases, date()
 */

$mesAtual = (int) date("m");

echo "=== Estação do Ano (Hemisfério Sul) ===\n";
echo "Mês atual: " . date("F") . " ({$mesAtual})\n";

switch ($mesAtual) {
    case 12: case 1: case 2:
        $estacao = "Verão";
        $icone = "☀";
        $dica = "Ideal para pescar no rio! Prepare a Sougayilang.";
        break;
    case 3: case 4: case 5:
        $estacao = "Outono";
        $icone = "🍂";
        $dica = "Boa época para ajustar os kits de robótica.";
        break;
    case 6: case 7: case 8:
        $estacao = "Inverno";
        $icone = "❄";
        $dica = "Café na Genio S Plus e Minecraft Education.";
        break;
    case 9: case 10: case 11:
        $estacao = "Primavera";
        $icone = "🌸";
        $dica = "Período de preparação para a OBI.";
        break;
}

echo "Estação: {$icone} {$estacao}\n";
echo "Dica: {$dica}\n";