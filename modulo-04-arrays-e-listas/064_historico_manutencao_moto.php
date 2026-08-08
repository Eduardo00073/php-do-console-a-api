<?php
/**
 * Exercício 064 — Histórico de Manutenção (Array Associativo)
 *
 * @description Arrays com chaves nomeadas (como dicionários).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array associativo, chaves string, foreach com key => value
 */

$manutencoes = [
    "2025-03-10" => "Troca de óleo sintético",
    "2025-06-22" => "Calibragem de pneus + corrente",
    "2025-08-15" => "Troca de pastilha de freio",
    "2026-01-05" => "Revisão geral 10.000km",
    "2026-06-30" => "Troca de óleo + filtro"
];

echo "=== Histórico de Manutenção — MT-03 ===\n";

foreach ($manutencoes as $data => $servico) {
    echo "[{$data}] {$servico}\n";
}

echo "\nÚltima manutenção: " . end($manutencoes) . "\n";
echo "Total de serviços: " . count($manutencoes) . "\n";