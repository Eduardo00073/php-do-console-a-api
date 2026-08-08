<?php
/**
 * Exercício 045 — Leitura de Pinos Digitais do Arduino
 *
 * @description FOR com incremento customizado (passo de 2).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for com passo, simulação de hardware
 */

echo "=== Teste de Pinos — Arduino Uno R3 ===\n";

// Testando pinos pares (2, 4, 6, 8, 10, 12)
echo "Pinos pares:\n";
for ($pino = 2; $pino <= 12; $pino += 2) {
    $estado = rand(0, 1) ? "HIGH" : "LOW";
    echo "  Pino D{$pino}: {$estado}\n";
}

// Testando pinos ímpares (3, 5, 7, 9, 11)
echo "Pinos ímpares (PWM~):\n";
for ($pino = 3; $pino <= 11; $pino += 2) {
    $pwm = rand(0, 255);
    echo "  Pino D{$pino}~: PWM={$pwm}\n";
}