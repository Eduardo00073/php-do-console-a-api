<?php
/**
 * Exercício 008 — Escopo de Variáveis
 *
 * @description Variáveis locais, globais e a palavra-chave global.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    escopo local, global, $GLOBALS
 */

$professorGlobal = "Eduardo"; // Variável global

function exibirProfessor() {
    // Variáveis globais NÃO são acessíveis dentro de funções automaticamente:
    // echo $professorGlobal; // <-- Isso daria um aviso (undefined variable)!

    // Solução 1: usar a palavra-chave global
    global $professorGlobal;
    echo "Dentro da função (global): {$professorGlobal}\n";
}

function usandoGlobals() {
    // Solução 2: usar o array superglobal $GLOBALS
    echo "Dentro da função (\$GLOBALS): " . $GLOBALS['professorGlobal'] . "\n";
}

function variavelLocal() {
    $local = "Essa variável só existe aqui dentro.";
    echo "Local: {$local}\n";
}

exibirProfessor();
usandoGlobals();
variavelLocal();
// echo $local; // <-- ERRO: variável $local não existe fora da função
echo "Fora das funções: {$professorGlobal}\n";