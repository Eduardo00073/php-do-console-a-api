<?php
/**
 * Exercício 191 — Convertendo Arrays PHP em JSON
 *
 * @description Transforma estruturas de dados PHP no formato JSON.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    json_encode, JSON_PRETTY_PRINT
 */

$coords = [
    "escola_blocoA" => ["x" => 150, "y" => 64, "z" => -300],
    "quadra"        => ["x" => 180, "y" => 64, "z" => -350]
];

$json = json_encode($coords, JSON_PRETTY_PRINT);

echo "=== JSON Output ===\n";
echo $json . "\n";