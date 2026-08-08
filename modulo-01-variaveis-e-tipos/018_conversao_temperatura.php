<?php
/**
 * Exercício 018 — Conversão de Temperatura (Sensor Arduino)
 *
 * @description Converte Celsius para Fahrenheit e Kelvin — simulando leitura
 *              de um sensor DHT11 no Arduino.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    fórmulas matemáticas, round(), conversões
 */

$leituraCelsius = 32.5; // Simulação de leitura do sensor

$fahrenheit = round(($leituraCelsius * 9 / 5) + 32, 2);
$kelvin     = round($leituraCelsius + 273.15, 2);

echo "=== Sensor de Temperatura — Arduino DHT11 ===\n";
echo "Leitura bruta: {$leituraCelsius}°C\n";
echo "Fahrenheit: {$fahrenheit}°F\n";
echo "Kelvin: {$kelvin}K\n";

// Alerta simples baseado na leitura:
$status = ($leituraCelsius > 30) ? "QUENTE" : "NORMAL";
echo "Status do laboratório: {$status}\n";