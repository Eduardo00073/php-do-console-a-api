<?php
/**
 * Exercício 001 — Hello World do Professor
 *
 * @description Primeiro contato com o PHP via Console (CLI).
 *              Ensina o uso do comando 'echo' e caracteres de escape (\n).
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    echo, \n, strings literais, CLI
 */

// No modo CLI, o PHP não renderiza HTML — usamos \n para quebrar linha.
echo "=== Bem-vindo ao PHP via Console! ===\n";
echo "Prof. Eduardo Junior Alcântara da Silva\n";
echo "Desenvolvedor desde 2013 | Docente há 3 anos\n";
echo "Análise e Desenvolvimento de Sistemas — Lógica & Web\n";

// Também é possível usar aspas simples — mas aí o \n não funciona:
echo 'Essa linha NÃO vai pular com \n dentro de aspas simples.' . "\n";

// print é uma alternativa ao echo (retorna 1, echo não retorna nada):
print("Usando print também funciona.\n");