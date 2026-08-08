<?php
/**
 * Exercício 074 — Contador de Frequência
 *
 * @description Conta quantas vezes cada elemento aparece em um array.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array_count_values, contagem de frequência
 */

$respostas = ["Scratch", "Arduino", "Micro:bit", "Scratch", "Arduino", 
              "Scratch", "Micro:bit", "Arduino", "Scratch", "Arduino"];

echo "=== Pesquisa: Plataforma Favorita ===\n";

$contagem = array_count_values($respostas);
arsort($contagem); // Ordenar por quantidade (maior primeiro)

foreach ($contagem as $plataforma => $votos) {
    $barra = str_repeat("█", $votos);
    echo "{$plataforma}: {$barra} ({$votos} votos)\n";
}

echo "Total de respostas: " . count($respostas) . "\n";