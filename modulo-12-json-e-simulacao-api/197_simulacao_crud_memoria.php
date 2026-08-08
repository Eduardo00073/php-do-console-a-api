<?php
/**
 * Exercício 197 — CRUD Completo em Memória/JSON
 *
 * @description Simula operações Create, Read, Update, Delete via verbos HTTP.
 * @author      Eduardo Junior Alcântara da Silva
 * @module      Módulo 12 — JSON e Simulação de API
 * @concepts    CRUD REST, $_SERVER['REQUEST_METHOD']
 */

header('Content-Type: application/json');

$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
        echo json_encode(["acao" => "Listando registros"]);
        break;
    case 'POST':
        echo json_encode(["acao" => "Novo registro criado"]);
        break;
    case 'DELETE':
        echo json_encode(["acao" => "Registro removido"]);
        break;
    default:
        http_response_code(45);
        echo json_encode(["erro" => "Método não suportado"]);
}