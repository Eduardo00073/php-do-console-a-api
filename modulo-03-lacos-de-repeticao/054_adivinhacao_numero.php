<?php
/**
 * Exercício 054 — Jogo de Adivinhação de Número
 *
 * @description Simulação de um jogo onde o "jogador" tenta adivinhar.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    while, rand, break, simulação
 */

$numeroSecreto = rand(1, 50);
$maxTentativas = 7;
$tentativa     = 0;
$acertou       = false;

echo "=== Jogo: Adivinhe o Número (1-50) ===\n";

while ($tentativa < $maxTentativas && !$acertou) {
    $tentativa++;
    $chute = rand(1, 50); // Simulando chutes aleatórios
    
    echo "Tentativa {$tentativa}: Chute = {$chute}";
    
    if ($chute === $numeroSecreto) {
        echo " — 🎯 ACERTOU!\n";
        $acertou = true;
    } elseif ($chute < $numeroSecreto) {
        echo " — É MAIOR ↑\n";
    } else {
        echo " — É MENOR ↓\n";
    }
}

if (!$acertou) {
    echo "Game Over! O número era {$numeroSecreto}.\n";
}