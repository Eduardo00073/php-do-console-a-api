<?php
/**
 * Exercício 061 — Lista de Pedido do Lanche
 *
 * @description Arrays indexados — criação, acesso e exibição.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    array, [], índices, count()
 */

$pedido = ["Pizza Calabresa", "Max Dog Duplo", "Creme de Avelã", "Coca-Cola"];

echo "=== Pedido — Império da Pizza ===\n";
echo "Total de itens: " . count($pedido) . "\n";

for ($i = 0; $i < count($pedido); $i++) {
    $numero = $i + 1;
    echo "{$numero}. {$pedido[$i]}\n";
}

// Adicionando item
$pedido[] = "Porção de Batata";
echo "Adicionado: {$pedido[4]}\n";
echo "Novo total: " . count($pedido) . " itens\n";