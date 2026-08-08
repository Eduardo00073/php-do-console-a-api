<?php
/**
 * Exercício 083 — Calculadora ADC do Arduino
 *
 * @description Converte valor analógico (0-1023) para voltagem (0-5V).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    parâmetros numéricos, round(), cálculos em função
 */

function lerAnalogico($valorADC, $resolucaoBits = 10, $voltagemRef = 5.0) {
    $maxValor = pow(2, $resolucaoBits) - 1; // 1023 para 10 bits
    $voltagem = ($valorADC / $maxValor) * $voltagemRef;
    return round($voltagem, 3);
}

echo "=== Leituras Analógicas — Arduino ===\n";

$leituras = [0, 256, 512, 768, 1023];
foreach ($leituras as $leitura) {
    $volts = lerAnalogico($leitura);
    echo "ADC={$leitura} → {$volts}V\n";
}