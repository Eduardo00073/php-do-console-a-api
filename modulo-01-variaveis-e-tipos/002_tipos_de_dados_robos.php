<?php
/**
 * Exercício 002 — Tipos de Dados com Robôs
 *
 * @description Demonstra os tipos primitivos: String, Integer, Float, Boolean.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 01 — Variáveis e Tipos
 * @concepts    string, int, float, bool, declaração de variáveis
 */

// String — texto entre aspas
$nomePlataforma = "BBC Micro:bit";

// Integer — números inteiros
$quantidadePinos = 25;

// Float — números decimais (ponto flutuante)
$frequenciaProcessador = 16.5; // MHz

// Boolean — verdadeiro ou falso
$suportaBluetooth = true;

echo "--- Especificações do Robô ---\n";
echo "Plataforma: " . $nomePlataforma . "\n";
echo "Pinos Ativos: " . $quantidadePinos . "\n";
echo "Frequência: " . $frequenciaProcessador . " MHz\n";
// PHP converte true para "1" ao concatenar; usamos o ternário para exibir texto:
echo "Bluetooth: " . ($suportaBluetooth ? "Sim" : "Não") . "\n";