<?php
/**
 * Exercício 076 — Buscar e Substituir em Array
 *
 * @description Encontra um valor e o substitui por outro.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_search, substituição por índice
 */

$materiais = ["Scratch 2.0", "Micro:bit V1", "Arduino Uno R2", "Tinkercad"];

echo "=== Atualização de Materiais ===\n";
echo "Antes: " . implode(", ", $materiais) . "\n";

// Atualizar versões
$atualizacoes = [
    "Scratch 2.0"   => "Scratch 3.0",
    "Micro:bit V1"  => "BBC Micro:bit V2",
    "Arduino Uno R2" => "Arduino Uno R4 WiFi"
];

foreach ($atualizacoes as $antigo => $novo) {
    $indice = array_search($antigo, $materiais);
    if ($indice !== false) {
        $materiais[$indice] = $novo;
        echo "Atualizado: {$antigo} → {$novo}\n";
    }
}

echo "Depois: " . implode(", ", $materiais) . "\n";