<?php
/**
 * Exercício 105 — Buscar e Substituir em Strings
 *
 * @description Substitui ocorrências de texto com str_replace.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    str_replace, str_ireplace, substituição em massa
 */

$template = "Olá {ALUNO}, sua nota na turma {TURMA} foi {NOTA}. Prof. {PROFESSOR}.";

// Substituição simples
$mensagem = str_replace(
    ["{ALUNO}", "{TURMA}", "{NOTA}", "{PROFESSOR}"],
    ["Lucas Ferreira", "8ºB", "8.5", "Eduardo"],
    $template
);

echo "=== Template de Mensagem ===\n";
echo $mensagem . "\n";

// Removendo caracteres indesejados
$telefone = "(18) 99999-8888";
$apenasNumeros = str_replace(["(", ")", " ", "-"], "", $telefone);
echo "\nTelefone limpo: {$apenasNumeros}\n";

// str_ireplace: case-insensitive
$frase = "PHP é legal, php é poderoso, Php é versátil.";
$corrigido = str_ireplace("php", "PHP", $frase);
echo "Corrigido: {$corrigido}\n";