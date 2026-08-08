<?php
/**
 * Exercício 103 — Explode e Implode
 *
 * @description Quebra strings em arrays e reconstrói.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    explode, implode, split/join
 */

$csvLinha = "Lucas,8ºB,8.5,92%,Aprovado";
$caminho  = "/home/eduardo/projetos/ava/index.php";

echo "=== Explode (String → Array) ===\n";

// Quebra CSV por vírgula
$campos = explode(",", $csvLinha);
echo "Aluno: {$campos[0]} | Turma: {$campos[1]} | Nota: {$campos[2]}\n";

// Quebra path
$partes = explode("/", $caminho);
echo "Arquivo: " . end($partes) . "\n";

echo "\n=== Implode (Array → String) ===\n";

$tags = ["PHP", "Robótica", "Arduino", "Educação"];
echo "Tags (vírgula): " . implode(", ", $tags) . "\n";
echo "Tags (pipe): " . implode(" | ", $tags) . "\n";
echo "Tags (hashtag): #" . implode(" #", $tags) . "\n";