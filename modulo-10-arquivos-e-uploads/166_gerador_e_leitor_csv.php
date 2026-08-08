<?php
/**
 * Exercício 166 — Leitura e Escrita de Arquivos CSV
 *
 * @description Manipula arquivos CSV usando fputcsv e fgetcsv.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    fputcsv, fgetcsv, manipulação de planilhas CSV
 */

$caminhoCSV = __DIR__ . '/alunos.csv';

// Escrever CSV
$fp = fopen($caminhoCSV, 'w');
fputcsv($fp, ['ID', 'Nome', 'Turma', 'Nota']);
fputcsv($fp, [1, 'Ana Silva', '6ºA', 9.5]);
fputcsv($fp, [2, 'Lucas Ferreira', '8ºB', 8.0]);
fclose($fp);

echo "=== CSV Gerado ===\n";

// Ler CSV
if (($handle = fopen($caminhoCSV, "r")) !== FALSE) {
    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
        echo implode(" | ", $data) . "\n";
    }
    fclose($handle);
}