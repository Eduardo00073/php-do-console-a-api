<?php
/**
 * Exercício 192 — Decodificando JSON para PHP
 *
 * @description Converte uma string JSON em array associativo ou objeto PHP.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    json_decode, conversão para array
 */

$jsonString = '{"placa":"Arduino Uno","sensores":3,"status":"operacional"}';

$arrayData = json_decode($jsonString, true);

echo "=== Objeto Decodificado ===\n";
echo "Placa: " . $arrayData['placa'] . "\n";
echo "Status: " . $arrayData['status'] . "\n";