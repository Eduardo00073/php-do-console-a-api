<?php
/**
 * Exercício 195 — Recebendo JSON via POST (php://input)
 *
 * @description Captura o payload JSON bruto enviado no corpo da requisição.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    file_get_contents('php://input'), payload JSON
 */

header('Content-Type: application/json');

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["erro" => "Payload JSON inválido"]);
    exit;
}

echo json_encode([
    "status" => "criado",
    "recebido" => $data
]);