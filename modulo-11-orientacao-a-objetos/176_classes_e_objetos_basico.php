<?php
/**
 * Exercício 176 — Minha Primeira Classe e Objeto
 *
 * @description Define uma classe simples e instancia objetos.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 11 — Orientação a Objetos
 * @concepts    class, new, propriedades públicas, instociação
 */

class PlacaDesenvolvimento {
    public string $nome;
    public string $microcontrolador;
    public float $voltagem;
}

$arduino = new PlacaDesenvolvimento();
$arduino->nome = "Arduino Uno R3";
$arduino->microcontrolador = "ATmega328P";
$arduino->voltagem = 5.0;

$microbit = new PlacaDesenvolvimento();
$microbit->nome = "BBC Micro:bit V2";
$microbit->microcontrolador = "nRF52833";
$microbit->voltagem = 3.3;

echo "=== Plataformas de Robótica ===\n";
echo "Placa: {$arduino->nome} ({$arduino->voltagem}V)\n";
echo "Placa: {$microbit->nome} ({$microbit->voltagem}V)\n";