<?php
/**
 * Exercício 193 — Construindo um Endpoint de API REST
 *
 * @description Retorna resposta com Header Content-Type: application/json.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    header Content-Type, API REST básica
 */

header('Content-Type: application/json; charset=utf-8');

$resposta = [
    "status" => "sucesso",
    "mensagem" => "API de Robótica Ativa",
    "dados" => [
        "dispositivo" => "BBC Micro:bit V2",
        "temperatura" => 26.8
    ]
];

echo json_encode($resposta);