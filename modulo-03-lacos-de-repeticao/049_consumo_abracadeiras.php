<?php
/**
 * Exercício 049 — Consumo de Abraçadeiras de Nylon
 *
 * @description FOR com operação de subtração acumulada.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for, subtração acumulada, controle de estoque
 */

$estoque = 100;
$porCaboUsado = 2; // 2 abraçadeiras por cabo de rede

echo "=== Consumo de Abraçadeiras — Organização de Cabos ===\n";

for ($cabo = 1; $cabo <= 20; $cabo++) {
    $estoque -= $porCaboUsado;
    echo "Cabo {$cabo} organizado — Estoque: {$estoque} abraçadeiras\n";
    
    if ($estoque <= 10) {
        echo "⚠ ALERTA: Estoque baixo! Comprar mais.\n";
        break; // Interrompe o loop
    }
}

echo "Abraçadeiras restantes: {$estoque}\n";