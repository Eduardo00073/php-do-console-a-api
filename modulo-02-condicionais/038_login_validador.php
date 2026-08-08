<?php
/**
 * Exercício 038 — Validador de Login (Console)
 *
 * @description Simula uma verificação de credenciais no terminal.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    comparação de strings, === (estrito), operadores lógicos
 */

// Credenciais válidas (simulando dados de um "banco")
$loginCorreto = "prof.eduardo";
$senhaCorreta = "SenhaSegura2026!";

// Dados "digitados" (em produção viriam de um formulário)
$loginDigitado = "prof.eduardo";
$senhaDigitada = "SenhaSegura2026!";

echo "=== Login — Painel Administrativo ===\n";

// Usando === para comparação estrita (tipo E valor devem ser iguais)
if ($loginDigitado === $loginCorreto && $senhaDigitada === $senhaCorreta) {
    echo "✓ Login realizado com sucesso!\n";
    echo "Bem-vindo, Prof. Eduardo Junior Alcântara da Silva.\n";
    echo "Último acesso: " . date("d/m/Y H:i:s") . "\n";
} elseif ($loginDigitado === $loginCorreto) {
    echo "✗ Senha incorreta. Tente novamente.\n";
} else {
    echo "✗ Usuário não encontrado no sistema.\n";
}