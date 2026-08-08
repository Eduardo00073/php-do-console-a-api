<?php
/**
 * Exercício 167 — Persistência Simples com JSON
 *
 * @description Salva e carrega dados de configuração usando arquivos JSON.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 10 — Arquivos e Uploads
 * @concepts    file_put_contents + json_encode, file_get_contents + json_decode
 */

$caminhoJSON = __DIR__ . '/config_robo.json';

$configuracao = [
    "placa" => "Arduino Uno R3",
    "sensores" => ["ultrassonico", "dht11", "ldr"],
    "calibrado" => true,
    "versao" => 2.1
];

// Salvar
file_put_contents($caminhoJSON, json_encode($configuracao, JSON_PRETTY_PRINT));
echo "=== Configuração JSON Salva ===\n";

// Carregar
$dadosLidos = json_decode(file_get_contents($caminhoJSON), true);
echo "Placa: " . $dadosLidos['placa'] . "\n";
echo "Sensores: " . implode(", ", $dadosLidos['sensores']) . "\n";