<?php
/**
 * Exercício 005 — Constantes (define e const)
 *
 * @description Valores que não mudam durante a execução do script.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    define(), const, constantes, PHP_EOL
 */

// define() — funciona em qualquer escopo
define("AUTOR", "Eduardo Junior Alcântara da Silva");
define("VERSAO_SISTEMA", "2.0");
define("ANO_INICIO", 2013);

// const — funciona apenas no escopo global (não dentro de if/funções)
const ESCOLA = "Escola de Tecnologia";
const MAX_ALUNOS_TURMA = 35;

echo "Sistema AVA v" . VERSAO_SISTEMA . "\n";
echo "Desenvolvido por: " . AUTOR . "\n";
echo "Em atividade desde " . ANO_INICIO . "\n";
echo "Escola: " . ESCOLA . " — Máx. " . MAX_ALUNOS_TURMA . " alunos/turma\n";

// Constante pré-definida do PHP:
echo "Quebra de linha do SO: " . PHP_EOL;
echo "Versão do PHP: " . PHP_VERSION . "\n";