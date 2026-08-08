<?php
/**
 * Exercício 021 — Verificação de Troca de Óleo
 *
 * @description Alerta quando a quilometragem exige troca de óleo na MT-03.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    if/else, comparação >=, variáveis de controle
 */

$kmAtual       = 15400;
$kmUltimaTroca = 10000;
$intervaloTroca = 5000;

$kmDesdeUltima = $kmAtual - $kmUltimaTroca;

echo "=== Controle de Manutenção MT-03 ===\n";
echo "Km rodados desde a troca: {$kmDesdeUltima}\n";

if ($kmDesdeUltima >= $intervaloTroca) {
    echo "⚠ ALERTA: Hora de trocar o óleo da MT-03!\n";
    echo "Km excedidos: " . ($kmDesdeUltima - $intervaloTroca) . " km\n";
} else {
    $restante = $intervaloTroca - $kmDesdeUltima;
    echo "✓ Óleo OK. Faltam {$restante} km para a próxima troca.\n";
}