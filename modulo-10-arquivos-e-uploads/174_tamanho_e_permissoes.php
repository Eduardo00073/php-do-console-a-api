<?php
/**
 * Exercício 174 — Verificação de Tamanho e Permissões de Arquivos
 *
 * @description Inspeciona permissões de leitura/escrita e tamanho em MB.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    is_readable, is_writable, filesize, format_bytes
 */

$file = __FILE__;

echo "=== Metadados do Arquivo ===\n";
echo "Arquivo: " . basename($file) . "\n";
echo "Tamanho: " . filesize($file) . " bytes\n";
echo "Pode ler? " . (is_readable($file) ? "Sim" : "Não") . "\n";
echo "Pode escrever? " . (is_writable($file) ? "Sim" : "Não") . "\n";