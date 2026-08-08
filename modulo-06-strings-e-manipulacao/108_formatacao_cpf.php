<?php
/**
 * Exercício 108 — Formatação de CPF
 *
 * @description Formata e valida CPFs usando manipulação de strings.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 06 — Strings e Manipulação
 * @concepts    substr, preg_replace, formatação
 */

function formatarCPF($cpf) {
    // Remove tudo que não é número
    $cpf = preg_replace('/\D/', '', $cpf);
    
    if (strlen($cpf) !== 11) return "CPF inválido (precisa de 11 dígitos)";
    
    // Aplica a máscara XXX.XXX.XXX-XX
    return substr($cpf, 0, 3) . '.' . 
           substr($cpf, 3, 3) . '.' . 
           substr($cpf, 6, 3) . '-' . 
           substr($cpf, 9, 2);
}

echo "=== Formatador de CPF ===\n";
echo formatarCPF("12345678900") . "\n";
echo formatarCPF("123.456.789-00") . "\n"; // Já formatado, reformata
echo formatarCPF("123") . "\n"; // Inválido