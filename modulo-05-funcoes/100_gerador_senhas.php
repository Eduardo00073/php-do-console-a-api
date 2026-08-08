<?php
/**
 * Exercício 100 — Gerador de Senhas Seguras
 *
 * @description Função que gera senhas aleatórias com critérios customizáveis.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 05 — Funções
 * @concepts    str_shuffle, substr, geração aleatória, parâmetros booleanos
 */

function gerarSenha($tamanho = 12, $comEspeciais = true, $comNumeros = true) {
    $letras   = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numeros  = '0123456789';
    $especiais = '!@#$%&*_-+=';
    
    $caracteres = $letras;
    if ($comNumeros) $caracteres .= $numeros;
    if ($comEspeciais) $caracteres .= $especiais;
    
    $senha = '';
    $max = strlen($caracteres) - 1;
    for ($i = 0; $i < $tamanho; $i++) {
        $senha .= $caracteres[rand(0, $max)];
    }
    return $senha;
}

echo "=== Gerador de Senhas ===\n";

for ($i = 1; $i <= 5; $i++) {
    echo "Senha {$i}: " . gerarSenha(16) . "\n";
}

echo "\nSenha simples (sem especiais): " . gerarSenha(8, false) . "\n";
echo "PIN numérico: " . gerarSenha(6, false, true) . "\n";