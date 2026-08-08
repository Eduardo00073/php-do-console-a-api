<?php
/**
 * Exercício 196 — Códigos de Status HTTP na API (200, 404, 500)
 *
 * @description Define http_response_code() de acordo com o resultado da ação.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    http_response_code, códigos de resposta HTTP
 */

header('Content-Type: application/json');

$id = intval($_GET['id'] ?? 0);

if ($id === 1) {
    http_response_code(200);
    echo json_encode(["id" => 1, "item" => "Kit Arduino Uno R3"]);
} else {
    http_response_code(404);
    echo json_encode(["erro" => "Recurso não encontrado"]);
}