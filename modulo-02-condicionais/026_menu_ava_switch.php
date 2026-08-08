<?php
/**
 * Exercício 026 — Menu do AVA com Switch
 *
 * @description Navegação por módulos do AVA usando switch/case.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 02 — Condicionais
 * @concepts    switch, case, break, default
 */

$moduloSelecionado = 3;

echo "=== Menu do AVA — Escola de Tecnologia ===\n";
echo "Módulo selecionado: {$moduloSelecionado}\n";
echo "Carregando: ";

switch ($moduloSelecionado) {
    case 1:
        echo "Introdução à Lógica de Programação\n";
        echo "Ferramenta: Scratch 3.0\n";
        break;
    case 2:
        echo "Robótica com BBC Micro:bit\n";
        echo "Ferramenta: MakeCode Editor\n";
        break;
    case 3:
        echo "Eletrônica e Arduino\n";
        echo "Ferramenta: Arduino IDE + Tinkercad\n";
        break;
    case 4:
        echo "Desenvolvimento Web Básico\n";
        echo "Ferramenta: VS Code\n";
        break;
    default:
        echo "Módulo não encontrado. Exibindo página inicial.\n";
}