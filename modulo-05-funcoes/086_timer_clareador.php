<?php
/**
 * Exercício 086 — Timer do Gel Clareador
 *
 * @description Função com lógica condicional interna.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    condições dentro de funções, retorno condicional
 */

function statusClareador($minutosDecorridos, $tempoRecomendado = 15) {
    $restante = $tempoRecomendado - $minutosDecorridos;
    
    if ($restante > 5) {
        return "⏳ Em andamento. Faltam {$restante} minutos.";
    } elseif ($restante > 0) {
        return "⚡ Quase lá! Faltam apenas {$restante} minutos.";
    } else {
        return "✅ Tempo atingido! Pode retirar o gel clareador.";
    }
}

echo "=== Timer — Clareador Dental ===\n";
foreach ([3, 8, 12, 15, 18] as $minuto) {
    echo "Minuto {$minuto}: " . statusClareador($minuto) . "\n";
}