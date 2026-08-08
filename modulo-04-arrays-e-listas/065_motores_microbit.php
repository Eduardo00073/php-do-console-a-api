<?php
/**
 * Exercício 065 — Configuração de Motores (Micro:bit)
 *
 * @description Arrays associativos para mapear configurações de hardware.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 04 — Arrays e Listas
 * @concepts    arrays associativos, acesso por chave, modificação
 */

$motores = [
    "esquerdo" => ["pino" => "P0", "pwm" => 255, "direcao" => "frente"],
    "direito"  => ["pino" => "P1", "pwm" => 200, "direcao" => "frente"],
];

echo "=== Configuração do Carrinho Micro:bit ===\n";

foreach ($motores as $lado => $config) {
    echo strtoupper($lado) . ": Pino={$config['pino']} PWM={$config['pwm']} Dir={$config['direcao']}\n";
}

// Ajustando para virar à direita
$motores["direito"]["pwm"] = 100;
echo "\nApós curva à direita:\n";
echo "Esquerdo: PWM={$motores['esquerdo']['pwm']} | Direito: PWM={$motores['direito']['pwm']}\n";