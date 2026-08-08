<?php
/**
 * Exercício 080 — Simulação de Carrinho de Compras
 *
 * @description Usa arrays para simular um carrinho com total dinâmico.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    arrays complexos, array_reduce, cálculos
 */

$carrinho = [
    ["item" => "Película Galaxy S26", "preco" => 45.90, "qtd" => 2],
    ["item" => "Mouse Laser Gamer",   "preco" => 120.50, "qtd" => 1],
    ["item" => "Abraçadeiras 100un",  "preco" => 18.90, "qtd" => 3],
    ["item" => "Café Nescafé Dolce",  "preco" => 24.99, "qtd" => 2],
];

echo "=== Carrinho de Compras ===\n";

$totalGeral = 0;
foreach ($carrinho as $produto) {
    $subtotal = $produto['preco'] * $produto['qtd'];
    $totalGeral += $subtotal;
    echo "{$produto['qtd']}x {$produto['item']}: R$ " . number_format($subtotal, 2, ',', '.') . "\n";
}

echo "-----------------------------------\n";
echo "TOTAL: R$ " . number_format($totalGeral, 2, ',', '.') . "\n";

$totalItens = array_sum(array_column($carrinho, 'qtd'));
echo "Itens no carrinho: {$totalItens}\n";