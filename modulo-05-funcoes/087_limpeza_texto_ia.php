<?php
/**
 * Exercício 087 — Limpeza de Texto para IA
 *
 * @description Limpa e formata saídas de chatbots (Gemini/Claude).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    str_replace, trim, preg_replace, pipeline de funções
 */

function limparSaidaIA($texto) {
    // Remove quebras de linha excessivas
    $texto = preg_replace('/\n{3,}/', "\n\n", $texto);
    // Remove espaços duplicados
    $texto = preg_replace('/\s{2,}/', ' ', $texto);
    // Remove markdown residual
    $texto = str_replace(['**', '##', '```'], '', $texto);
    return trim($texto);
}

function formatarParaExibicao($texto) {
    $limpo = limparSaidaIA($texto);
    $palavras = str_word_count($limpo);
    return "({$palavras} palavras) {$limpo}";
}

$textoIA = "##  Resposta  do **Gemini**\n\n\nO PHP é uma   linguagem  muito  utilizada.\n\n\n\n```código aqui```";

echo "=== Formatador de IA ===\n";
echo "Entrada: {$textoIA}\n\n";
echo "Saída: " . formatarParaExibicao($textoIA) . "\n";