<?php
/**
 * Exercício 050 — Teste de Double Click do Mouse
 *
 * @description Simulação de teste de cliques usando FOR.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    for, rand(), simulação
 */

echo "=== Teste de Cliques — Mouse Laser Gamer ===\n";

$totalTestes = 10;
$clicksOk    = 0;
$doubleClick = 0;

for ($teste = 1; $teste <= $totalTestes; $teste++) {
    $tempoMs = rand(1, 80); // Tempo entre cliques em ms
    
    if ($tempoMs < 20) {
        echo "Teste {$teste}: {$tempoMs}ms — ⚠ DOUBLE CLICK detectado\n";
        $doubleClick++;
    } else {
        echo "Teste {$teste}: {$tempoMs}ms — ✓ OK\n";
        $clicksOk++;
    }
}

echo "\nResultado: {$clicksOk}/{$totalTestes} normais, {$doubleClick} double clicks\n";
echo ($doubleClick == 0) ? "Mouse em perfeito estado!\n" : "Mouse precisa de manutenção.\n";