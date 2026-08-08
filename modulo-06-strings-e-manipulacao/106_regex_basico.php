<?php
/**
 * Exercício 106 — Expressões Regulares Básicas
 *
 * @description Introdução a regex com preg_match e preg_match_all.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    preg_match, regex, padrões
 */

echo "=== Regex Básico ===\n";

// Verificar se contém números
$texto = "Arduino tem 14 pinos digitais e 6 analógicos.";
preg_match_all('/\d+/', $texto, $numeros);
echo "Números encontrados: " . implode(", ", $numeros[0]) . "\n";

// Verificar formato de e-mail (simplificado)
$emails = ["eduardo@escola.edu.br", "invalido@", "aluno@escola.com", "@nada.com"];
foreach ($emails as $email) {
    $valido = preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
    echo "{$email}: " . ($valido ? "✓ Válido" : "✗ Inválido") . "\n";
}