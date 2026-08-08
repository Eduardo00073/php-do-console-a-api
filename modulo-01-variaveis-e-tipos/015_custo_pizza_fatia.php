<?php
/**
 * Exercício 015 — Custo por Fatia da Pizza
 *
 * @description Divide o preço de uma pizza inteira pelo número de fatias
 *              e calcula rateio entre amigos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    divisão, number_format, cenários de uso
 */

$precoPizza    = 65.00;
$totalFatias   = 8;
$pessoasNoRolo = 3; // Eduardo + 2 amigos

$custoPorFatia   = $precoPizza / $totalFatias;
$custoPorPessoa  = $precoPizza / $pessoasNoRolo;
$fatiasPorPessoa = floor($totalFatias / $pessoasNoRolo);
$fatiasSobrando  = $totalFatias % $pessoasNoRolo;

echo "=== Império da Pizza ===\n";
echo "Pizza inteira: R$ " . number_format($precoPizza, 2, ',', '.') . "\n";
echo "Cada fatia: R$ " . number_format($custoPorFatia, 2, ',', '.') . "\n";
echo "Cada pessoa paga: R$ " . number_format($custoPorPessoa, 2, ',', '.') . "\n";
echo "Fatias por pessoa: {$fatiasPorPessoa}\n";
echo "Fatias sobrando: {$fatiasSobrando} (o professor ficou com elas)\n";