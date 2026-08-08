<?php
/**
 * Exercício 169 — Exclusão de Arquivos com unlink()
 *
 * @description Deleta arquivos do servidor de forma controlada.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    unlink, file_exists, limpeza de arquivos temporários
 */

$tempFile = __DIR__ . '/temp_log.txt';
file_put_contents($tempFile, "Log temporário");

echo "=== Gerenciamento de Arquivos ===\n";

if (file_exists($tempFile)) {
    unlink($tempFile);
    echo "Arquivo temporário deletado com sucesso!\n";
}