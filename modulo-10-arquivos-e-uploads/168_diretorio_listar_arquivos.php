<?php
/**
 * Exercício 168 — Listando Arquivos de um Diretório
 *
 * @description Explora pastas do servidor com scandir() e glob().
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    scandir, glob, manipulação de diretórios
 */

$pasta = __DIR__;

echo "=== Arquivos no Módulo 10 ===\n";

$arquivos = scandir($pasta);
foreach ($arquivos as $arq) {
    if ($arq !== '.' && $arq !== '..') {
        $tamanho = filesize($pasta . '/' . $arq);
        echo "- {$arq} ({$tamanho} bytes)\n";
    }
}