<?php
/**
 * Exercício 031 — Simulador de Semáforo com Arduino
 *
 * @description Simula a lógica de um semáforo controlado por Arduino.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    switch, estados, constantes de simulação
 */

$estadoAtual = "amarelo"; // vermelho, amarelo, verde

echo "=== Semáforo Arduino — Projeto Robótica ===\n";
echo "Estado atual: " . strtoupper($estadoAtual) . "\n";

switch ($estadoAtual) {
    case "vermelho":
        echo "LED Vermelho: ON (pino 2)\n";
        echo "LED Amarelo:  OFF\n";
        echo "LED Verde:    OFF\n";
        echo "Ação: PARE. Aguardar 5 segundos.\n";
        $proximoEstado = "verde";
        break;
    case "amarelo":
        echo "LED Vermelho: OFF\n";
        echo "LED Amarelo:  ON (pino 3)\n";
        echo "LED Verde:    OFF\n";
        echo "Ação: ATENÇÃO. Aguardar 2 segundos.\n";
        $proximoEstado = "vermelho";
        break;
    case "verde":
        echo "LED Vermelho: OFF\n";
        echo "LED Amarelo:  OFF\n";
        echo "LED Verde:    ON (pino 4)\n";
        echo "Ação: SIGA. Aguardar 5 segundos.\n";
        $proximoEstado = "amarelo";
        break;
}

echo "Próximo estado: " . strtoupper($proximoEstado) . "\n";