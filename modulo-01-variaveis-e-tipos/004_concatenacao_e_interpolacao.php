<?php
/**
 * Exercício 004 — Concatenação vs Interpolação de Strings
 *
 * @description Diferença entre usar o ponto (.) para concatenar e usar
 *              variáveis dentro de aspas duplas com chaves {}.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    concatenação, interpolação, aspas duplas vs simples
 */

$nome  = "Eduardo";
$cargo = "Professor de Robótica";
$escola = "Escola de Tecnologia";

// Concatenação com ponto (.)
echo "Nome: " . $nome . " | Cargo: " . $cargo . "\n";

// Interpolação com aspas duplas — variáveis são resolvidas automaticamente
echo "O professor $nome trabalha no $escola.\n";

// Usando chaves {} para delimitar claramente a variável
echo "Cargo: {$cargo} — Escola: {$escola}\n";

// Aspas simples NÃO interpretam variáveis:
echo 'Isso aqui não resolve: $nome e $cargo' . "\n";