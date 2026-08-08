<?php
/**
 * Exercício 063 — Equipamentos da Estação de Trabalho
 *
 * @description Verificar existência de itens com in_array e array_search.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    in_array, array_search, verificação
 */

$setup = [
    "Cadeira Ergonômica Preta",
    "Copo Térmico Branco",
    "Cafeteira Genio S Plus",
    "Mouse Laser Gamer",
    "Galaxy S26 Ultra",
    "Monitor 24 polegadas"
];

echo "=== Checklist do Setup ===\n";

$procurar = ["Cadeira Ergonômica Preta", "Teclado Mecânico", "Mouse Laser Gamer", "Webcam HD"];

foreach ($procurar as $item) {
    $posicao = array_search($item, $setup);
    if ($posicao !== false) {
        echo "✓ {$item} (posição {$posicao})\n";
    } else {
        echo "✗ {$item} — NÃO ENCONTRADO (adicionar à lista de compras)\n";
    }
}