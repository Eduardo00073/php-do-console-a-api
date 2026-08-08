<?php
/**
 * Exercício 102 — Extração de Substrings
 *
 * @description Recorta partes de uma string com substr.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    substr, posição, comprimento
 */

$cpf = "123.456.789-00";
$dataISO = "2026-08-08";
$nomeArquivo = "relatorio_ava_2026_final.pdf";

echo "=== Extração de Substrings ===\n";

// Primeiros caracteres
echo "CPF (3 primeiros dígitos): " . substr($cpf, 0, 3) . "\n";

// Últimos caracteres
echo "CPF (2 últimos dígitos): " . substr($cpf, -2) . "\n";

// Partes de data
echo "Ano: " . substr($dataISO, 0, 4) . "\n";
echo "Mês: " . substr($dataISO, 5, 2) . "\n";
echo "Dia: " . substr($dataISO, 8, 2) . "\n";

// Extensão do arquivo
$ponto = strrpos($nomeArquivo, ".");
echo "Extensão: " . substr($nomeArquivo, $ponto + 1) . "\n";
echo "Nome sem extensão: " . substr($nomeArquivo, 0, $ponto) . "\n";