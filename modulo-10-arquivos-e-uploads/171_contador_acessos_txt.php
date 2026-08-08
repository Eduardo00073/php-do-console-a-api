<?php
/**
 * Exercício 171 — Contador de Acessos Gravado em TXT
 *
 * @description Persiste a contagem total de acessos do site em um arquivo de texto.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    persitência em TXT, contador global
 */

$file = __DIR__ . '/total_visitas.txt';
$visitas = file_exists($file) ? (int)file_get_contents($file) : 0;
$visitas++;
file_put_contents($file, $visitas);

echo "=== Contador de Acessos Global ===\n";
echo "Total de visitas registradas no servidor: {$visitas}\n";