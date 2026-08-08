<?php
/**
 * Exercício 023 — Leitura de Sensor de Temperatura (Micro:bit)
 *
 * @description Decide ações automatizadas baseadas na temperatura do robô.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    if/elseif/else, múltiplas faixas de comparação
 */

$tempCelsius = 32;

echo "=== Monitor Térmico — BBC Micro:bit ===\n";
echo "Temperatura atual: {$tempCelsius}°C\n";

if ($tempCelsius > 40) {
    echo "🔴 CRÍTICO: Desligar motores imediatamente!\n";
} elseif ($tempCelsius > 30) {
    echo "🟡 ALERTA: Ligar cooler de resfriamento do chassi.\n";
} elseif ($tempCelsius > 20) {
    echo "🟢 NORMAL: Operação dentro dos parâmetros.\n";
} else {
    echo "🔵 FRIO: Pré-aquecer circuitos por 30 segundos.\n";
}