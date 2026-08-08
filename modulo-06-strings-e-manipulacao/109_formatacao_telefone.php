<?php
/**
 * Exercício 109 — Formatação de Telefone
 *
 * @description Aplica máscara de telefone brasileiro.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    preg_replace, máscaras, formatação
 */

function formatarTelefone($tel) {
    $tel = preg_replace('/\D/', '', $tel);
    
    if (strlen($tel) === 11) {
        // Celular: (XX) 9XXXX-XXXX
        return '(' . substr($tel, 0, 2) . ') ' . substr($tel, 2, 5) . '-' . substr($tel, 7);
    } elseif (strlen($tel) === 10) {
        // Fixo: (XX) XXXX-XXXX
        return '(' . substr($tel, 0, 2) . ') ' . substr($tel, 2, 4) . '-' . substr($tel, 6);
    }
    return "Formato inválido";
}

echo "=== Formatador de Telefone ===\n";
echo formatarTelefone("18999998888") . "\n";
echo formatarTelefone("1833331234") . "\n";
echo formatarTelefone("(18) 99999-8888") . "\n";
echo formatarTelefone("123") . "\n";