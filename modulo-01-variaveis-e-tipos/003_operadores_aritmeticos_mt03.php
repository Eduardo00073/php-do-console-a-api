<?php
/**
 * Exercício 003 — Operadores Aritméticos (Telemetria MT-03)
 *
 * @description Soma, subtração, multiplicação, divisão e módulo aplicados
 *              à rotina de manutenção da Yamaha MT-03.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    +, -, *, /, %, operadores aritméticos
 */

$kmAtual       = 15400;
$kmUltimaTroca = 10000;
$kmRodados     = $kmAtual - $kmUltimaTroca; // Subtração

$capacidadeTanque = 14;   // litros
$consumoMedio     = 22.5; // km/l
$autonomiaTotal   = $capacidadeTanque * $consumoMedio; // Multiplicação

$litrosGastos = $kmRodados / $consumoMedio; // Divisão
$restoKm      = $kmRodados % 1000;          // Módulo (resto)

echo "--- Telemetria Yamaha MT-03 ---\n";
echo "Km rodados desde a troca: {$kmRodados} km\n";
echo "Autonomia máxima: {$autonomiaTotal} km\n";
echo "Litros gastos estimados: " . round($litrosGastos, 1) . " L\n";
echo "Resto da divisão por 1000: {$restoKm} km\n";