<?php
/**
 * Exercício 011 — Controle de Doses da Cafeteira
 *
 * @description Calcula quantos cafés a Genio S Plus rende com base em
 *              diferentes tipos de bebida.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    floor(), ceil(), divisão inteira
 */

$reservatorioMl = 800; // Capacidade total

$doseExpresso    = 40;  // ml por café expresso
$doseLungo       = 110; // ml por café lungo
$doseChocolate   = 200; // ml por chocolate quente

// floor() arredonda para baixo (não dá pra fazer "meio café")
$expressoPossivel   = floor($reservatorioMl / $doseExpresso);
$lungoPossivel      = floor($reservatorioMl / $doseLungo);
$chocolatePossivel  = floor($reservatorioMl / $doseChocolate);

echo "=== Cafeteira Genio S Plus ===\n";
echo "Reservatório: {$reservatorioMl}ml\n";
echo "Expressos possíveis: {$expressoPossivel}\n";
echo "Lungos possíveis: {$lungoPossivel}\n";
echo "Chocolates possíveis: {$chocolatePossivel}\n";

// ceil() arredonda pra cima — útil para saber quantos recarregamentos precisa:
$recargasParaAula = ceil(30 / $expressoPossivel); // 30 cafés pra uma semana de aula
echo "Recargas para 30 expressos: {$recargasParaAula}\n";