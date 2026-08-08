<?php
/**
 * Exercício 014 — Contagem de Peças do Kit de Ferramentas
 *
 * @description Soma e organiza a contagem de itens da caixa de ferramentas.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    soma de variáveis, operadores de atribuição (+=)
 */

$kitCatraca      = 46;  // peças
$abracadeirasNyl = 100; // unidades
$alicateCrimp    = 1;
$chavesTorx      = 8;
$parafusosSoltos = 23;

// Operador de atribuição composta
$totalPecas = 0;
$totalPecas += $kitCatraca;
$totalPecas += $abracadeirasNyl;
$totalPecas += $alicateCrimp;
$totalPecas += $chavesTorx;
$totalPecas += $parafusosSoltos;

echo "=== Inventário — Caixa de Ferramentas ===\n";
echo "Kit Catraca:   {$kitCatraca} peças\n";
echo "Abraçadeiras:  {$abracadeirasNyl} un.\n";
echo "Alicate Crimp: {$alicateCrimp} un.\n";
echo "Chaves Torx:   {$chavesTorx} un.\n";
echo "Parafusos:     {$parafusosSoltos} un.\n";
echo "-----------------------------\n";
echo "TOTAL: {$totalPecas} itens\n";