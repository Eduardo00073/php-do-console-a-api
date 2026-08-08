<?php
/**
 * Exercício 092 — Parâmetros com Valor Padrão
 *
 * @description Funções com argumentos opcionais.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    valores default, parâmetros opcionais
 */

function configurarRobo($nome, $velocidade = 50, $direcao = "frente", $som = false) {
    $config  = "Robô: {$nome}\n";
    $config .= "  Velocidade: {$velocidade}%\n";
    $config .= "  Direção: {$direcao}\n";
    $config .= "  Som: " . ($som ? "Ligado" : "Desligado") . "\n";
    return $config;
}

echo "=== Configuração de Robôs ===\n\n";
echo configurarRobo("Explorer-1") . "\n"; // Usa todos os defaults
echo configurarRobo("Racer-X", 100, "frente", true) . "\n"; // Tudo customizado
echo configurarRobo("Lento-Bot", 20) . "\n"; // Só muda velocidade