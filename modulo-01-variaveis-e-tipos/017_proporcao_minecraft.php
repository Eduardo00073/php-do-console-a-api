<?php
/**
 * Exercício 017 — Proporção de Blocos no Minecraft
 *
 * @description Calcula razões entre materiais para construção no
 *              Minecraft Education Edition.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    razão, proporção, divisão
 */

$blocosPedra   = 64;  // 1 stack
$blocosMadeira = 16;
$blocosVidro   = 8;
$blocosTotal   = $blocosPedra + $blocosMadeira + $blocosVidro;

$razaoPedraMadeira = $blocosPedra / $blocosMadeira;
$percentualPedra   = round(($blocosPedra / $blocosTotal) * 100, 1);
$percentualMadeira = round(($blocosMadeira / $blocosTotal) * 100, 1);
$percentualVidro   = round(($blocosVidro / $blocosTotal) * 100, 1);

echo "=== Materiais — Mapa da Escola (Minecraft) ===\n";
echo "Pedra:   {$blocosPedra} blocos ({$percentualPedra}%)\n";
echo "Madeira: {$blocosMadeira} blocos ({$percentualMadeira}%)\n";
echo "Vidro:   {$blocosVidro} blocos ({$percentualVidro}%)\n";
echo "Razão Pedra/Madeira: {$razaoPedraMadeira}:1\n";