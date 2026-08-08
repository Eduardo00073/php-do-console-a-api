<?php
/**
 * Exercício 019 — Calculadora de IMC
 *
 * @description Calcula o Índice de Massa Corporal usando peso e altura.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    pow(), fórmulas, round(), variáveis compostas
 */

$peso   = 78.5; // kg
$altura = 1.75; // metros

// IMC = peso / (altura²)
$imc = $peso / pow($altura, 2);
$imc = round($imc, 1);

echo "=== Calculadora de IMC ===\n";
echo "Peso: {$peso} kg\n";
echo "Altura: {$altura} m\n";
echo "IMC: {$imc}\n";

// Classificação rápida:
echo "Faixa: ";
if ($imc < 18.5) echo "Abaixo do peso\n";
elseif ($imc < 25) echo "Peso normal\n";
elseif ($imc < 30) echo "Sobrepeso\n";
else echo "Obesidade\n";