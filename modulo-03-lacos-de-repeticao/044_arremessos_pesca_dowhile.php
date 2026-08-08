<?php
/**
 * Exercício 044 — Arremessos de Pesca com DO-WHILE
 *
 * @description DO-WHILE executa pelo menos uma vez antes de verificar.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 03 — Laços de Repetição
 * @concepts    do-while, execução garantida, rand()
 */

echo "=== Sessão de Pesca — Molinete 4000 ===\n";

$arremesso = 0;
$peixePego = false;

do {
    $arremesso++;
    // Simula chance de 30% de pegar um peixe
    $sorte = rand(1, 10);
    $peixePego = ($sorte <= 3);
    
    if ($peixePego) {
        echo "Arremesso {$arremesso}: 🐟 PEIXE FISGADO!\n";
    } else {
        echo "Arremesso {$arremesso}: Nada por enquanto...\n";
    }
} while (!$peixePego && $arremesso < 10);

if (!$peixePego) {
    echo "Dia fraco. Hora de trocar a isca.\n";
}