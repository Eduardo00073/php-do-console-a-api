<?php
/**
 * Exercício 113 — Contador de Palavras
 *
 * @description Conta palavras, caracteres e frases de um texto.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    str_word_count, substr_count, análise de texto
 */

$texto = "O PHP é uma linguagem versátil. É usada em servidores web. 
Também roda no console. Professor Eduardo utiliza PHP nas aulas de robótica 
do Escola de Tecnologia.";

$palavras   = str_word_count($texto);
$caracteres = mb_strlen($texto);
$charSemEsp = mb_strlen(str_replace(' ', '', $texto));
$frases     = substr_count($texto, '.') + substr_count($texto, '!') + substr_count($texto, '?');
$linhas     = substr_count($texto, "\n") + 1;

echo "=== Análise de Texto ===\n";
echo "Palavras: {$palavras}\n";
echo "Caracteres (com espaço): {$caracteres}\n";
echo "Caracteres (sem espaço): {$charSemEsp}\n";
echo "Frases: {$frases}\n";
echo "Linhas: {$linhas}\n";

// Palavras mais comuns
$listaPalavras = str_word_count(strtolower($texto), 1);
$frequencia = array_count_values($listaPalavras);
arsort($frequencia);
echo "\nPalavras mais frequentes:\n";
$top5 = array_slice($frequencia, 0, 5, true);
foreach ($top5 as $palavra => $count) {
    echo "  \"{$palavra}\": {$count}x\n";
}