<?php
/**
 * Exercício 048 — Gerador de Coordenadas Minecraft
 *
 * @description Loop duplo (aninhado) para gerar grade de coordenadas.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    loops aninhados, grids
 */

echo "=== Grade de Construção — Minecraft Education ===\n";
echo "Mapa da escola — planta baixa:\n\n";

$tamanho = 5;

for ($z = 0; $z < $tamanho; $z++) {
    for ($x = 0; $x < $tamanho; $x++) {
        echo "[{$x},{$z}] ";
    }
    echo "\n";
}

echo "\nTotal de blocos na fundação: " . ($tamanho * $tamanho) . "\n";