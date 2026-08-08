<?php
/**
 * Exercício 199 — Habilitando CORS na API
 *
 * @description Envia cabeçalhos Access-Control-Allow-Origin para requisições cross-origin.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    CORS, Access-Control-Allow-Origin
 */

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

echo json_encode(["status" => "ok", "cors" => "habilitado para qualquer origem"]);