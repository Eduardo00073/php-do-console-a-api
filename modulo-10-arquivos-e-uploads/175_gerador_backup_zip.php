<?php
/**
 * Exercício 175 — Compactação de Arquivos em formato ZIP
 *
 * @description Usa a extensão ZipArchive para criar backups compactados.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    ZipArchive, backup de arquivos
 */

echo "=== Backup de Scripts ===\n";

if (class_exists('ZipArchive')) {
    $zip = new ZipArchive();
    $zipName = __DIR__ . '/backup_modulo10.zip';

    if ($zip->open($zipName, ZipArchive::CREATE) === TRUE) {
        $zip->addFromString("leia-me.txt", "Backup dos exercícios de PHP.");
        $zip->close();
        echo "✓ Backup compactado gerado com sucesso: backup_modulo10.zip\n";
    }
} else {
    echo "Extensão ZipArchive não habilitada nesta instalação de PHP.\n";
}