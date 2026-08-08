<?php
/**
 * Exercício 110 — Sanitização de Texto
 *
 * @description Limpa dados de entrada contra XSS e injeção.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    htmlspecialchars, strip_tags, filter_input, segurança
 */

function sanitizar($texto) {
    $texto = trim($texto);                          // Remove espaços
    $texto = strip_tags($texto);                    // Remove tags HTML
    $texto = htmlspecialchars($texto, ENT_QUOTES);  // Escapa caracteres especiais
    return $texto;
}

echo "=== Sanitização de Entrada ===\n";

$entradas = [
    '  Texto normal  ',
    '<script>alert("XSS")</script>',
    'Nome do aluno: <b>Lucas</b>',
    "O'Brien & Filhos",
    '"><img src=x onerror=alert(1)>',
];

foreach ($entradas as $entrada) {
    $limpo = sanitizar($entrada);
    echo "Entrada: {$entrada}\n";
    echo "Saída:   {$limpo}\n\n";
}