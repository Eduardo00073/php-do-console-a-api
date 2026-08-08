<?php
/**
 * Exercício 162 — Lendo Arquivos de Texto (.txt)
 *
 * @description Lê o conteúdo de um arquivo TXT com a função file().
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    file(), file_exists, leitura linha por linha
 */

$caminho = __DIR__ . '/diario_tcc.txt';

echo "=== Leitor do Diário TCC ===\n";

if (file_exists($caminho)) {
    $linhas = file($caminho);
    foreach ($linhas as $n => $linha) {
        echo "Linha " . ($n + 1) . ": " . htmlspecialchars($linha);
    }
} else {
    echo "Arquivo ainda não existe. Execute o exercício 161 primeiro!\n";
}