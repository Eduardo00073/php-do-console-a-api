<?php
/**
 * Exercício 161 — Escrevendo em Arquivos de Texto (.txt)
 *
 * @description Grava anotações em arquivo de texto usando file_put_contents.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    file_put_contents, FILE_APPEND, PHP_EOL
 */

$caminho = __DIR__ . '/diario_tcc.txt';
$conteudo = "[" . date("Y-m-d H:i:s") . "] Anotação sobre o progresso do AVA escolar." . PHP_EOL;

file_put_contents($caminho, $conteudo, FILE_APPEND);

echo "=== Gravador TXT ===\n";
echo "Anotação gravada com sucesso em: " . basename($caminho) . "\n";