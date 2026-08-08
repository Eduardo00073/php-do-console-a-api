<?php
/**
 * Exercício 173 — Copiar e Renomear Arquivos com PHP
 *
 * @description Usa copy() e rename() para manipular arquivos existentes.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    copy, rename, manipulação do sistema de arquivos
 */

$origem = __DIR__ . '/origem.txt';
$copia = __DIR__ . '/copia.txt';
$novoNome = __DIR__ . '/renomeado.txt';

file_put_contents($origem, "Arquivo Original");

copy($origem, $copia);
echo "Arquivo copiado!\n";

rename($copia, $novoNome);
echo "Arquivo renomeado!\n";

// Limpeza
unlink($origem);
unlink($novoNome);