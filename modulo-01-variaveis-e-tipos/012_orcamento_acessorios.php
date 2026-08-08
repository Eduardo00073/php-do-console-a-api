<?php
/**
 * Exercício 012 — Orçamento de Acessórios
 *
 * @description Calcula o total de uma lista de compras de acessórios com
 *              quantidade e preço unitário.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    múltiplas variáveis, soma composta, number_format
 */

$peliculaS26Preco = 45.90;
$peliculaS26Qtd   = 2;

$mouseLaserPreco  = 120.50;
$mouseLaserQtd    = 1;

$abracadeiraPreco = 18.90;
$abracadeiraQtd   = 3; // 3 pacotes de 100

$totalPeliculas    = $peliculaS26Preco * $peliculaS26Qtd;
$totalMouse        = $mouseLaserPreco * $mouseLaserQtd;
$totalAbracadeiras = $abracadeiraPreco * $abracadeiraQtd;

$totalGeral = $totalPeliculas + $totalMouse + $totalAbracadeiras;

echo "=== Orçamento de Compras ===\n";
echo "2x Película S26: R$ " . number_format($totalPeliculas, 2, ',', '.') . "\n";
echo "1x Mouse Laser:  R$ " . number_format($totalMouse, 2, ',', '.') . "\n";
echo "3x Abraçadeiras: R$ " . number_format($totalAbracadeiras, 2, ',', '.') . "\n";
echo "----------------------------\n";
echo "TOTAL: R$ " . number_format($totalGeral, 2, ',', '.') . "\n";