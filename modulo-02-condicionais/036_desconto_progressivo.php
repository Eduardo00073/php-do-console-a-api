<?php
/**
 * Exercício 036 — Calculadora de Desconto Progressivo
 *
 * @description Aplica descontos maiores conforme o valor da compra aumenta.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    if/elseif, cálculos percentuais, formatação monetária
 */

$valorCompra = 320.00;

if ($valorCompra >= 500) {
    $percentual = 20;
} elseif ($valorCompra >= 300) {
    $percentual = 15;
} elseif ($valorCompra >= 100) {
    $percentual = 10;
} else {
    $percentual = 0;
}

$valorDesconto = $valorCompra * ($percentual / 100);
$valorFinal    = $valorCompra - $valorDesconto;

echo "=== Loja de Acessórios — Desconto Progressivo ===\n";
echo "Valor original: R$ " . number_format($valorCompra, 2, ',', '.') . "\n";
echo "Desconto: {$percentual}% (R$ " . number_format($valorDesconto, 2, ',', '.') . ")\n";
echo "Valor final: R$ " . number_format($valorFinal, 2, ',', '.') . "\n";