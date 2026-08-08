<?php
/**
 * Exercício 093 — Argumentos Variáveis (Splat Operator)
 *
 * @description Função que aceita qualquer quantidade de argumentos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    ...$args, func_get_args, variadic functions
 */

function mediaNotas(string $turma, float ...$notas): string {
    $total = count($notas);
    if ($total === 0) return "Sem notas para {$turma}.";
    
    $media = round(array_sum($notas) / $total, 1);
    return "{$turma}: Média = {$media} ({$total} notas)";
}

echo "=== Médias por Turma ===\n";
echo mediaNotas("6ºA", 8.5, 7.0, 9.2, 6.5) . "\n";
echo mediaNotas("7ºB", 9.0, 6.0, 8.0) . "\n";
echo mediaNotas("8ºC", 5.5, 7.2, 8.8, 9.5, 6.0, 7.0) . "\n";
echo mediaNotas("9ºD") . "\n"; // Sem notas