<?php
/**
 * Exercício 030 — Validador de Senha Segura
 *
 * @description Verifica se a senha atende aos critérios de segurança.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    strlen, preg_match, operadores lógicos &&
 */

$senha = "SenhaSegura2026!";

$temMinimo     = strlen($senha) >= 8;
$temMaiuscula  = preg_match('/[A-Z]/', $senha);
$temMinuscula  = preg_match('/[a-z]/', $senha);
$temNumero     = preg_match('/[0-9]/', $senha);
$temEspecial   = preg_match('/[!@#$%^&*]/', $senha);

echo "=== Validador de Senha — Link in Bio ===\n";
echo "Senha testada: " . str_repeat("*", strlen($senha)) . "\n";
echo "Mínimo 8 chars: " . ($temMinimo ? "✓" : "✗") . "\n";
echo "Tem maiúscula:  " . ($temMaiuscula ? "✓" : "✗") . "\n";
echo "Tem minúscula:  " . ($temMinuscula ? "✓" : "✗") . "\n";
echo "Tem número:     " . ($temNumero ? "✓" : "✗") . "\n";
echo "Tem especial:   " . ($temEspecial ? "✓" : "✗") . "\n";

$forte = $temMinimo && $temMaiuscula && $temMinuscula && $temNumero && $temEspecial;
echo "Resultado: " . ($forte ? "SENHA FORTE ✓" : "SENHA FRACA ✗") . "\n";