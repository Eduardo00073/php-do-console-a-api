<?php
/**
 * Exercício 084 — Calculadora de Precisão (ZType)
 *
 * @description Calcula precisão, WPM e pontuação de digitação.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    múltiplos parâmetros, retorno composto, array como retorno
 */

function calcularEstatisticas($acertos, $erros, $tempoMinutos) {
    $total = $acertos + $erros;
    $precisao = ($total > 0) ? round(($acertos / $total) * 100, 1) : 0;
    $wpm = ($tempoMinutos > 0) ? round($acertos / $tempoMinutos) : 0;
    $nota = ($precisao >= 95) ? "S" : (($precisao >= 80) ? "A" : (($precisao >= 60) ? "B" : "C"));
    
    return [
        "precisao" => $precisao,
        "wpm"      => $wpm,
        "nota"     => $nota,
    ];
}

echo "=== ZType — Estatísticas ===\n";

$stats = calcularEstatisticas(95, 5, 3);
echo "Precisão: {$stats['precisao']}%\n";
echo "WPM: {$stats['wpm']}\n";
echo "Nota: {$stats['nota']}\n";