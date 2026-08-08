<?php
/**
 * Exercício 016 — Pontuação no ZType
 *
 * @description Calcula o score de uma partida no jogo de digitação ZType
 *              usando multiplicadores e penalidades.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    operadores, condição simples com max()
 */

$palavrasDigitadas = 125;
$erros             = 8;
$multiplicador     = 1.5;
$penalidade        = 3; // pontos perdidos por erro

$scoreBruto    = $palavrasDigitadas * $multiplicador;
$descontoPenal = $erros * $penalidade;
$scoreFinal    = max(0, $scoreBruto - $descontoPenal); // nunca fica negativo

echo "=== ZType — Resultado da Partida ===\n";
echo "Palavras digitadas: {$palavrasDigitadas}\n";
echo "Erros: {$erros}\n";
echo "Score bruto: {$scoreBruto}\n";
echo "Penalidade: -{$descontoPenal}\n";
echo "Score final: {$scoreFinal}\n";