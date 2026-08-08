<?php
/**
 * Exercício 198 — Simulação de Autenticação por Bearer Token
 *
 * @description Valida o cabeçalho Authorization da requisição.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    Authorization Bearer Token, segurança de API
 */

header('Content-Type: application/json');

$headers = getallheaders();
$authHeader = $headers['Authorization'] ?? '';

if ($authHeader === 'Bearer secrettoken2026') {
    echo json_encode(["status" => "autorizado", "dados" => "Acesso concedido à API administrativa"]);
} else {
    http_response_code(401);
    echo json_encode(["erro" => "Não autorizado. Token inválido ou ausente."]);
}