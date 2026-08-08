<?php
/**
 * Exercício 101 — Validação de Tamanho de String
 *
 * @description Usa strlen/mb_strlen para validar comprimento de campos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    strlen, mb_strlen, validação
 */

function validarCampo($nome, $valor, $min, $max) {
    $tamanho = mb_strlen($valor);
    $valido = ($tamanho >= $min && $tamanho <= $max);
    $status = $valido ? "✓" : "✗";
    echo "{$status} {$nome}: \"{$valor}\" ({$tamanho} chars, aceita {$min}-{$max})\n";
    return $valido;
}

echo "=== Validação de Formulário ===\n";
validarCampo("Nome", "Eduardo Junior", 3, 50);
validarCampo("Login", "ed", 3, 20);
validarCampo("Bio", str_repeat("x", 200), 0, 150);
validarCampo("Senha", "Abc123!", 8, 32);